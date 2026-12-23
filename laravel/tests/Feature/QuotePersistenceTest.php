<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotePersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_quote_is_persisted_and_accumulates_quantities(): void
    {
        $product = $this->product(price: 10, stock: 20);

        $this->post(route('quote.add', $product), ['quantity' => 2])->assertRedirect();
        $this->post(route('quote.add', $product), ['quantity' => 1])->assertRedirect();

        $quote = Quote::query()->firstOrFail();

        $this->assertSame(Quote::STATUS_OPEN, $quote->status);
        $this->assertSame(3, $quote->items_count);
        $this->assertSame('30.00', $quote->total);
        $this->assertDatabaseHas('quote_items', [
            'quote_id' => $quote->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'unit_price' => 10,
            'subtotal' => 30,
        ]);

        $this->post(route('quote.update', $product), ['quantity' => 5])->assertRedirect(route('quote.show'));

        $quote->refresh();

        $this->assertSame(5, $quote->items_count);
        $this->assertSame('50.00', $quote->total);
    }

    public function test_quote_prices_are_refreshed_when_the_cart_changes(): void
    {
        $product = $this->product(price: 10, stock: 20);

        $this->post(route('quote.add', $product), ['quantity' => 2]);

        $product->update(['price' => 12.50]);

        $this->post(route('quote.add', $product), ['quantity' => 1]);

        $quote = Quote::query()->firstOrFail();

        $this->assertSame(3, $quote->items_count);
        $this->assertSame('37.50', $quote->total);
        $this->assertDatabaseHas('quote_items', [
            'product_id' => $product->id,
            'unit_price' => 12.5,
            'subtotal' => 37.5,
        ]);
    }

    public function test_quote_is_linked_to_the_authenticated_user(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VENTAS]);
        $product = $this->product(price: 10, stock: 20);

        $this->actingAs($user)
            ->post(route('quote.add', $product), ['quantity' => 1])
            ->assertRedirect();

        $this->assertDatabaseHas('quotes', [
            'user_id' => $user->id,
            'status' => Quote::STATUS_OPEN,
        ]);
    }

    public function test_legacy_session_quote_is_migrated_to_database(): void
    {
        $product = $this->product(price: 10, stock: 20);

        $this->withSession(['quote' => [(string) $product->id => 2]])
            ->get('/cotizacion')
            ->assertOk()
            ->assertSee('Cuaderno de prueba')
            ->assertSee('20.00');

        $this->assertDatabaseHas('quotes', [
            'status' => Quote::STATUS_OPEN,
            'items_count' => 2,
            'total' => 20,
        ]);
        $this->assertDatabaseHas('quote_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
        $this->assertNull(session('quote'));
        $this->assertNotNull(session('quote_id'));
    }

    public function test_idle_open_quotes_are_marked_abandoned_and_reopen_on_activity(): void
    {
        $product = $this->product(price: 10, stock: 20);

        $this->post(route('quote.add', $product), ['quantity' => 1]);

        $quote = Quote::query()->firstOrFail();
        $quote->forceFill(['last_activity_at' => now()->subHours(30)])->save();

        $this->artisan('quotes:mark-abandoned')->assertSuccessful();

        $this->assertSame(Quote::STATUS_ABANDONED, $quote->fresh()->status);

        $this->post(route('quote.add', $product), ['quantity' => 1]);

        $this->assertSame(Quote::STATUS_OPEN, $quote->fresh()->status);
        $this->assertSame(2, $quote->fresh()->items_count);
    }

    public function test_clear_removes_persisted_quote(): void
    {
        $product = $this->product(price: 10, stock: 20);

        $this->post(route('quote.add', $product), ['quantity' => 1]);
        $this->post(route('quote.clear'))->assertRedirect(route('quote.show'));

        $this->assertDatabaseCount('quotes', 0);
        $this->assertDatabaseCount('quote_items', 0);
        $this->assertNull(session('quote_id'));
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
