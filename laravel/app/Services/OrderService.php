<?php

namespace App\Services;

use App\Exceptions\OrderException;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Convierte una cotización abierta en un pedido con precios congelados.
     *
     * @param  array<string, mixed>  $customer
     */
    public function createFromQuote(Quote $quote, array $customer = []): Order
    {
        return DB::transaction(function () use ($quote, $customer): Order {
            $quote = Quote::query()
                ->with(['items.product'])
                ->whereKey($quote->getKey())
                ->lockForUpdate()
                ->first();

            if (! $quote instanceof Quote) {
                throw OrderException::quoteNotFound();
            }

            if ($quote->status === Quote::STATUS_CONVERTED || Order::query()->where('quote_id', $quote->id)->exists()) {
                throw OrderException::quoteAlreadyConverted();
            }

            if (! $quote->isOpen()) {
                throw OrderException::quoteNotOpen();
            }

            if ($quote->items->isEmpty()) {
                throw OrderException::emptyQuote();
            }

            $items = [];
            $subtotal = 0.0;

            foreach ($quote->items as $item) {
                $product = $item->product;
                $quantity = (int) $item->quantity;

                if (! $product instanceof Product || ! $product->is_active) {
                    throw OrderException::productUnavailable((int) $item->product_id);
                }

                if ($quantity <= 0) {
                    throw OrderException::emptyQuote();
                }

                if ($product->manage_stock && (float) $product->stock_quantity < $quantity) {
                    throw OrderException::insufficientStock($product->name);
                }

                $unitPrice = (float) $product->price;
                $lineSubtotal = round($unitPrice * $quantity, 2);
                $subtotal += $lineSubtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $subtotal = round($subtotal, 2);

            $order = Order::create([
                'number' => 'ORD-'.Str::upper((string) Str::ulid()),
                'quote_id' => $quote->id,
                'user_id' => $quote->user_id,
                'status' => Order::STATUS_PENDING,
                'payment_status' => Order::PAYMENT_UNPAID,
                'currency' => $quote->currency ?: (string) config('tanish.currency', 'PEN'),
                'subtotal' => $subtotal,
                'discount_total' => 0,
                'tax_total' => 0,
                'total' => $subtotal,
                'customer_name' => $customer['customer_name'] ?? $customer['name'] ?? null,
                'customer_email' => $customer['customer_email'] ?? $customer['email'] ?? null,
                'customer_phone' => $customer['customer_phone'] ?? $customer['phone'] ?? null,
                'customer_document_type' => $customer['customer_document_type'] ?? $customer['document_type'] ?? null,
                'customer_document_number' => $customer['customer_document_number'] ?? $customer['document_number'] ?? null,
                'shipping_address' => $customer['shipping_address'] ?? $customer['address'] ?? null,
                'notes' => $customer['notes'] ?? null,
            ]);

            $order->items()->createMany($items);

            $quote->forceFill([
                'status' => Quote::STATUS_CONVERTED,
                'converted_at' => now(),
                'items_count' => (int) array_sum(array_column($items, 'quantity')),
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'last_activity_at' => now(),
            ])->save();

            return $order->load('items');
        });
    }

    /**
     * Registra un pago de forma idempotente y actualiza el estado del pedido.
     *
     * @param  array<string, mixed>  $payload
     */
    public function registerPayment(
        Order $order,
        string $provider,
        float $amount,
        string $status = Payment::STATUS_PENDING,
        ?string $reference = null,
        array $payload = [],
    ): Payment {
        return DB::transaction(function () use ($order, $provider, $amount, $status, $reference, $payload): Payment {
            $order = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();

            $payment = null;

            if ($reference !== null) {
                $payment = Payment::query()
                    ->where('provider', $provider)
                    ->where('provider_reference', $reference)
                    ->lockForUpdate()
                    ->first();
            }

            $paidAt = $status === Payment::STATUS_APPROVED ? now() : null;

            if ($payment instanceof Payment) {
                $payment->fill([
                    'status' => $status,
                    'amount' => round($amount, 2),
                    'paid_at' => $paidAt ?? $payment->paid_at,
                    'payload' => $payload !== [] ? $payload : $payment->payload,
                ])->save();
            } else {
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'provider' => $provider,
                    'provider_reference' => $reference,
                    'status' => $status,
                    'amount' => round($amount, 2),
                    'currency' => $order->currency,
                    'paid_at' => $paidAt,
                    'payload' => $payload,
                ]);
            }

            $approved = (float) $order->payments()->where('status', Payment::STATUS_APPROVED)->sum('amount');

            if ($approved >= (float) $order->total) {
                $order->payment_status = Order::PAYMENT_PAID;
                $order->paid_at = $order->paid_at ?? now();

                if ($order->status === Order::STATUS_PENDING) {
                    $order->status = Order::STATUS_CONFIRMED;
                    $order->confirmed_at = $order->confirmed_at ?? now();
                }
            } elseif ($approved > 0) {
                $order->payment_status = Order::PAYMENT_PENDING;
                $order->paid_at = null;
            } elseif ($order->payments()->where('status', Payment::STATUS_PENDING)->exists()) {
                $order->payment_status = Order::PAYMENT_PENDING;
                $order->paid_at = null;
            } elseif ($order->payments()->where('status', Payment::STATUS_REFUNDED)->exists()) {
                $order->payment_status = Order::PAYMENT_REFUNDED;
                $order->paid_at = null;
            } elseif ($order->payments()->where('status', Payment::STATUS_REJECTED)->exists()) {
                $order->payment_status = Order::PAYMENT_FAILED;
                $order->paid_at = null;
            } else {
                $order->payment_status = Order::PAYMENT_UNPAID;
                $order->paid_at = null;
            }

            $order->save();

            return $payment->fresh();
        });
    }

    /**
     * Crea un borrador de comprobante electrónico para el pedido.
     *
     * @param  array<string, mixed>  $data
     */
    public function createInvoice(Order $order, array $data = []): Invoice
    {
        return DB::transaction(function () use ($order, $data): Invoice {
            $order = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            $documentType = (string) ($data['document_type'] ?? 'boleta');

            $existing = Invoice::query()
                ->where('order_id', $order->id)
                ->where('document_type', $documentType)
                ->whereNotIn('status', [Invoice::STATUS_CANCELLED, Invoice::STATUS_REJECTED])
                ->first();

            if ($existing instanceof Invoice) {
                return $existing;
            }

            $total = round((float) ($data['total'] ?? $order->total), 2);
            $igvRate = (float) config('tanish.tax.igv_rate', 0.18);
            $taxable = round($total / (1 + $igvRate), 2);

            return Invoice::create([
                'order_id' => $order->id,
                'document_type' => $documentType,
                'series' => $data['series'] ?? null,
                'number' => $data['number'] ?? null,
                'status' => Invoice::STATUS_DRAFT,
                'customer_document_type' => $data['customer_document_type'] ?? $order->customer_document_type,
                'customer_document_number' => $data['customer_document_number'] ?? $order->customer_document_number,
                'customer_name' => $data['customer_name'] ?? $order->customer_name,
                'currency' => $order->currency,
                'taxable_amount' => $taxable,
                'tax_amount' => round($total - $taxable, 2),
                'total' => $total,
                'payload' => $data['payload'] ?? null,
            ]);
        });
    }
}
