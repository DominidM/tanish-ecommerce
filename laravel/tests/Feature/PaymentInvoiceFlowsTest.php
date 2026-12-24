<?php

namespace Tests\Feature;

use App\Exceptions\OrderException;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Quote;
use App\Services\OrderService;
use App\Services\QuoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentInvoiceFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_partial_approved_payments_mark_pending_and_complete_when_covered(): void
    {
        $order = $this->orderFor($this->product(), 2);
        $service = app(OrderService::class);

        $service->registerPayment($order, 'mercadopago', 10, Payment::STATUS_APPROVED, 'mp-part-1');

        $this->assertSame(Order::PAYMENT_PENDING, $order->fresh()->payment_status);
        $this->assertSame(Order::STATUS_PENDING, $order->fresh()->status);
        $this->assertNull($order->fresh()->paid_at);

        $service->registerPayment($order, 'mercadopago', 10, Payment::STATUS_APPROVED, 'mp-part-2');

        $this->assertSame(Order::PAYMENT_PAID, $order->fresh()->payment_status);
        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);
        $this->assertDatabaseCount('payments', 2);
    }

    public function test_pending_and_rejected_payments_update_order_payment_status(): void
    {
        $service = app(OrderService::class);

        $order = $this->orderFor($this->product(), 2);
        $service->registerPayment($order, 'yape', 20, Payment::STATUS_PENDING, 'yape-1');
        $this->assertSame(Order::PAYMENT_PENDING, $order->fresh()->payment_status);

        $order2 = $this->orderFor($this->product()->fresh(), 2);
        $service->registerPayment($order2, 'mercadopago', 20, Payment::STATUS_REJECTED, 'mp-rej');
        $this->assertSame(Order::PAYMENT_FAILED, $order2->fresh()->payment_status);
    }

    public function test_a_refunded_payment_clears_paid_state(): void
    {
        $order = $this->orderFor($this->product(), 2);
        $service = app(OrderService::class);

        $service->registerPayment($order, 'mercadopago', 20, Payment::STATUS_APPROVED, 'mp-1');
        $this->assertSame(Order::PAYMENT_PAID, $order->fresh()->payment_status);

        $service->registerPayment($order, 'mercadopago', 20, Payment::STATUS_REFUNDED, 'mp-1');

        $this->assertSame(Order::PAYMENT_REFUNDED, $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->paid_at);
        $this->assertDatabaseHas('payments', ['provider_reference' => 'mp-1', 'status' => Payment::STATUS_REFUNDED]);
    }

    public function test_inactive_product_cannot_be_converted_to_order(): void
    {
        $product = $this->product();
        $quote = $this->quoteFor($product, 1);
        $product->update(['is_active' => false]);

        $this->expectException(OrderException::class);

        try {
            app(OrderService::class)->createFromQuote($quote);
        } finally {
            $this->assertDatabaseCount('orders', 0);
            $this->assertSame(Quote::STATUS_OPEN, $quote->fresh()->status);
        }
    }

    public function test_invoice_factura_uses_customer_document_and_is_unique_per_order(): void
    {
        $order = $this->orderFor($this->product(), 2, [
            'name' => 'Empresa SAC',
            'document_type' => 'RUC',
            'document_number' => '20123456789',
        ]);
        $service = app(OrderService::class);

        $invoice = $service->createInvoice($order, [
            'document_type' => 'factura',
            'series' => 'F001',
            'number' => '00000001',
        ]);
        $again = $service->createInvoice($order, ['document_type' => 'factura']);

        $this->assertSame($invoice->id, $again->id);
        $this->assertSame('factura', $invoice->document_type);
        $this->assertSame('RUC', $invoice->customer_document_type);
        $this->assertSame('20123456789', $invoice->customer_document_number);
        $this->assertSame('20.00', $invoice->total);
        $this->assertDatabaseCount('invoices', 1);
    }

    private function orderFor(Product $product, int $quantity, array $customer = []): Order
    {
        $quote = $this->quoteFor($product, $quantity);

        return app(OrderService::class)->createFromQuote($quote, $customer);
    }

    private function quoteFor(Product $product, int $quantity): Quote
    {
        app(QuoteService::class)->add($product, $quantity);

        return Quote::query()->latest('id')->firstOrFail();
    }

    private function product(): Product
    {
        return Product::create([
            'sku' => 'SKU-'.uniqid(),
            'name' => 'Cuaderno de prueba',
            'slug' => 'cuaderno-de-prueba-'.uniqid(),
            'price' => 10,
            'manage_stock' => true,
            'stock_quantity' => 20,
            'stock_status' => 'instock',
            'is_active' => true,
        ]);
    }
}
