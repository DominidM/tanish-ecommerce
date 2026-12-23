<?php

namespace Tests\Feature;

use App\Exceptions\OrderException;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quote;
use App\Services\OrderService;
use App\Services\QuoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_quote_is_converted_to_an_order_with_price_snapshots(): void
    {
        $product = $this->product(price: 10, stock: 20);
        $quote = $this->quoteFor($product, 2);
        $product->update(['price' => 99]);

        $order = app(OrderService::class)->createFromQuote($quote, [
            'name' => 'Cliente Prueba',
            'email' => 'cliente@example.com',
            'phone' => '+51 999 999 999',
            'document_type' => 'DNI',
            'document_number' => '12345678',
            'address' => 'Av. Siempre Viva 123',
        ]);

        $product->update(['price' => 150]);

        $this->assertStringStartsWith('ORD-', $order->number);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(Order::PAYMENT_UNPAID, $order->payment_status);
        $this->assertSame('198.00', $order->total);
        $this->assertSame('Cliente Prueba', $order->customer_name);
        $this->assertSame('cliente@example.com', $order->customer_email);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Cuaderno de prueba',
            'quantity' => 2,
            'unit_price' => 99,
            'subtotal' => 198,
        ]);
        $this->assertSame(Quote::STATUS_CONVERTED, $quote->fresh()->status);
        $this->assertNotNull($quote->fresh()->converted_at);
    }

    public function test_a_quote_cannot_be_converted_twice(): void
    {
        $product = $this->product(price: 10, stock: 20);
        $quote = $this->quoteFor($product, 1);
        $service = app(OrderService::class);

        $service->createFromQuote($quote);

        $this->expectException(OrderException::class);

        try {
            $service->createFromQuote($quote);
        } finally {
            $this->assertDatabaseCount('orders', 1);
        }
    }

    public function test_an_order_cannot_be_created_without_enough_stock(): void
    {
        $product = $this->product(price: 10, stock: 1);
        $quote = $this->quoteFor($product, 2);

        $this->expectException(OrderException::class);

        try {
            app(OrderService::class)->createFromQuote($quote);
        } finally {
            $this->assertDatabaseCount('orders', 0);
            $this->assertSame(Quote::STATUS_OPEN, $quote->fresh()->status);
        }
    }

    public function test_approved_payment_marks_order_as_paid_and_is_idempotent(): void
    {
        $product = $this->product(price: 10, stock: 20);
        $order = app(OrderService::class)->createFromQuote($this->quoteFor($product, 2));
        $service = app(OrderService::class);

        $service->registerPayment(
            $order,
            'mercadopago',
            20,
            Payment::STATUS_APPROVED,
            'mp-123'
        );

        $service->registerPayment(
            $order,
            'mercadopago',
            20,
            Payment::STATUS_APPROVED,
            'mp-123'
        );

        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'provider' => 'mercadopago',
            'provider_reference' => 'mp-123',
            'status' => Payment::STATUS_APPROVED,
            'amount' => 20,
        ]);
        $this->assertSame(Order::PAYMENT_PAID, $order->fresh()->payment_status);
        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);
    }

    public function test_invoice_draft_is_created_once_and_includes_igv(): void
    {
        $product = $this->product(price: 10, stock: 20);
        $order = app(OrderService::class)->createFromQuote($this->quoteFor($product, 2));
        $service = app(OrderService::class);

        $invoice = $service->createInvoice($order);
        $again = $service->createInvoice($order);

        $this->assertSame($invoice->id, $again->id);
        $this->assertDatabaseCount('invoices', 1);
        $this->assertSame(Invoice::STATUS_DRAFT, $invoice->status);
        $this->assertSame('20.00', $invoice->total);
        $this->assertSame(round(20 / 1.18, 2), (float) $invoice->taxable_amount);
        $this->assertSame(round(20 - round(20 / 1.18, 2), 2), (float) $invoice->tax_amount);
    }

    private function quoteFor(Product $product, int $quantity): Quote
    {
        $service = app(QuoteService::class);
        $service->add($product, $quantity);

        return Quote::query()->latest('id')->firstOrFail();
    }

    private function product(float $price, float $stock): Product
    {
        return Product::create([
            'sku' => 'SKU-TEST',
            'name' => 'Cuaderno de prueba',
            'slug' => 'cuaderno-de-prueba',
            'price' => $price,
            'manage_stock' => true,
            'stock_quantity' => $stock,
            'stock_status' => 'instock',
            'is_active' => true,
        ]);
    }
}
