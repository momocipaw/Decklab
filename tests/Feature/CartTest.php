<?php

namespace Tests\Feature;

use App\Models\Deck;
use App\Models\Griptape;
use App\Models\Truck;
use App\Models\Wheel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Blackbox Test: Cart Management
 *
 * Menguji penambahan item ke keranjang dari berbagai produk,
 * update quantity, dan penghapusan item. Cart berbasis session.
 */
class CartTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // Helper: Buat produk aktif untuk testing
    // =========================================================================

    private function createDeck(array $attrs = []): Deck
    {
        return Deck::create(array_merge([
            'name'      => 'Test Deck 8.0"',
            'size'      => 8.0,
            'price'     => 350000,
            'stock'     => 10,
            'is_active' => true,
        ], $attrs));
    }

    private function createWheel(array $attrs = []): Wheel
    {
        return Wheel::create(array_merge([
            'name'          => 'Test Wheels 52mm',
            'hardness_type' => 'soft',
            'durometer'     => '78A',
            'price'         => 200000,
            'stock'         => 10,
            'is_active'     => true,
        ], $attrs));
    }

    private function createTruck(array $attrs = []): Truck
    {
        return Truck::create(array_merge([
            'name'      => 'Test Truck Standard',
            'type'      => 'standard',
            'price'     => 280000,
            'stock'     => 10,
            'is_active' => true,
        ], $attrs));
    }

    private function createGriptape(array $attrs = []): Griptape
    {
        return Griptape::create(array_merge([
            'name'      => 'Test Griptape Black',
            'price'     => 75000,
            'stock'     => 10,
            'is_active' => true,
        ], $attrs));
    }

    // =========================================================================
    // TC-CART-001: Halaman Cart Dapat Diakses (kosong)
    // =========================================================================

    /** @test */
    public function cart_page_is_accessible_without_login()
    {
        $response = $this->get('/cart');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-CART-002: Deck Berhasil Ditambahkan ke Keranjang
    // =========================================================================

    /** @test */
    public function deck_can_be_added_to_cart_with_customization()
    {
        $deck = $this->createDeck();

        $response = $this->post('/deck/add-to-cart', [
            'deck_id' => $deck->id,
            'color'   => '#FF0000',
            'effect'  => 'matte',
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        // Verifikasi session cart berisi deck
        $cart = session('cart');
        $this->assertNotEmpty($cart);
        $this->assertEquals('deck', $cart[0]['product_type']);
        $this->assertEquals($deck->id, $cart[0]['product_id']);
    }

    // =========================================================================
    // TC-CART-003: Deck Gagal Ditambahkan — deck_id Tidak Valid
    // =========================================================================

    /** @test */
    public function adding_nonexistent_deck_to_cart_returns_validation_error()
    {
        $response = $this->post('/deck/add-to-cart', [
            'deck_id' => 9999,
            'color'   => '#000000',
        ]);

        $response->assertSessionHasErrors('deck_id');
    }

    // =========================================================================
    // TC-CART-004: Effect Glossy Menambahkan Harga Rp 50.000
    // =========================================================================

    /** @test */
    public function glossy_effect_adds_50000_to_deck_price()
    {
        $deck = $this->createDeck(['price' => 350000]);

        $this->post('/deck/add-to-cart', [
            'deck_id' => $deck->id,
            'color'   => '#000000',
            'effect'  => 'glossy',
        ]);

        $cart = session('cart');
        $this->assertEquals(50000, $cart[0]['customization']['effect_price']);
    }

    // =========================================================================
    // TC-CART-005: Effect Matte Tidak Menambahkan Harga
    // =========================================================================

    /** @test */
    public function matte_effect_adds_zero_to_deck_price()
    {
        $deck = $this->createDeck(['price' => 350000]);

        $this->post('/deck/add-to-cart', [
            'deck_id' => $deck->id,
            'color'   => '#FFFFFF',
            'effect'  => 'matte',
        ]);

        $cart = session('cart');
        $this->assertEquals(0, $cart[0]['customization']['effect_price']);
    }

    // =========================================================================
    // TC-CART-006: Wheel Berhasil Ditambahkan ke Keranjang (tanpa kustomisasi)
    // =========================================================================

    /** @test */
    public function wheel_can_be_added_to_cart_without_customization()
    {
        $wheel = $this->createWheel();

        $response = $this->post('/wheel/add-to-cart', [
            'wheel_id' => $wheel->id,
        ]);

        $response->assertRedirect(route('cart.index'));

        $cart = session('cart');
        $this->assertNotEmpty($cart);
        $this->assertEquals('wheel', $cart[0]['product_type']);
        $this->assertNull($cart[0]['customization']);
    }

    // =========================================================================
    // TC-CART-007: Wheel Gagal Ditambahkan — wheel_id Tidak Valid
    // =========================================================================

    /** @test */
    public function adding_nonexistent_wheel_returns_validation_error()
    {
        $response = $this->post('/wheel/add-to-cart', [
            'wheel_id' => 9999,
        ]);

        $response->assertSessionHasErrors('wheel_id');
    }

    // =========================================================================
    // TC-CART-008: Truck Berhasil Ditambahkan ke Keranjang
    // =========================================================================

    /** @test */
    public function truck_can_be_added_to_cart_with_valid_size()
    {
        $truck = $this->createTruck();

        $response = $this->post('/truck/add-to-cart', [
            'truck_id' => $truck->id,
            'size'     => '139',
        ]);

        $response->assertRedirect(route('cart.index'));

        $cart = session('cart');
        $this->assertEquals('truck', $cart[0]['product_type']);
        $this->assertEquals('139', $cart[0]['customization']['size']);
    }

    // =========================================================================
    // TC-CART-009: Truck Gagal Ditambahkan — Ukuran Tidak Valid
    // =========================================================================

    /** @test */
    public function adding_truck_with_invalid_size_fails_validation()
    {
        $truck = $this->createTruck();

        $response = $this->post('/truck/add-to-cart', [
            'truck_id' => $truck->id,
            'size'     => '200',  // tidak ada di validasi (139, 144, 149)
        ]);

        $response->assertSessionHasErrors('size');
    }

    // =========================================================================
    // TC-CART-010: Griptape Berhasil Ditambahkan ke Keranjang
    // =========================================================================

    /** @test */
    public function griptape_can_be_added_to_cart_without_customization()
    {
        $griptape = $this->createGriptape();

        $response = $this->post('/griptape/add-to-cart', [
            'griptape_id' => $griptape->id,
        ]);

        $response->assertRedirect(route('cart.index'));

        $cart = session('cart');
        $this->assertEquals('griptape', $cart[0]['product_type']);
    }

    // =========================================================================
    // TC-CART-011: Griptape Gagal — griptape_id Tidak Valid
    // =========================================================================

    /** @test */
    public function adding_nonexistent_griptape_returns_validation_error()
    {
        $response = $this->post('/griptape/add-to-cart', [
            'griptape_id' => 9999,
        ]);

        $response->assertSessionHasErrors('griptape_id');
    }

    // =========================================================================
    // TC-CART-012: Quantity Item Berhasil Diperbarui
    // =========================================================================

    /** @test */
    public function cart_item_quantity_can_be_updated()
    {
        $deck = $this->createDeck();

        // Tambahkan item ke cart via session
        $this->withSession([
            'cart' => [[
                'product_type' => 'deck',
                'product_id'   => $deck->id,
                'quantity'     => 1,
                'unit_price'   => 350000.0,
                'customization' => null,
            ]],
        ]);

        $response = $this->patch('/cart/0', ['quantity' => 3]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    // =========================================================================
    // TC-CART-013: Update Quantity Gagal — Quantity = 0 (min:1)
    // =========================================================================

    /** @test */
    public function updating_cart_quantity_to_zero_fails_validation()
    {
        $deck = $this->createDeck();

        $this->withSession([
            'cart' => [[
                'product_type'  => 'deck',
                'product_id'    => $deck->id,
                'quantity'      => 1,
                'unit_price'    => 350000.0,
                'customization' => null,
            ]],
        ]);

        $response = $this->patch('/cart/0', ['quantity' => 0]);

        $response->assertSessionHasErrors('quantity');
    }

    // =========================================================================
    // TC-CART-014: Update Quantity Gagal — Quantity > 10 (max:10)
    // =========================================================================

    /** @test */
    public function updating_cart_quantity_above_ten_fails_validation()
    {
        $deck = $this->createDeck();

        $this->withSession([
            'cart' => [[
                'product_type'  => 'deck',
                'product_id'    => $deck->id,
                'quantity'      => 1,
                'unit_price'    => 350000.0,
                'customization' => null,
            ]],
        ]);

        $response = $this->patch('/cart/0', ['quantity' => 11]);

        $response->assertSessionHasErrors('quantity');
    }

    // =========================================================================
    // TC-CART-015: Item Berhasil Dihapus dari Keranjang
    // =========================================================================

    /** @test */
    public function cart_item_can_be_removed()
    {
        $deck = $this->createDeck();

        $this->withSession([
            'cart' => [[
                'product_type'  => 'deck',
                'product_id'    => $deck->id,
                'quantity'      => 1,
                'unit_price'    => 350000.0,
                'customization' => null,
            ]],
        ]);

        $response = $this->delete('/cart/0');

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $cart = session('cart');
        $this->assertEmpty($cart);
    }

    // =========================================================================
    // TC-CART-016: Hapus Item — Response JSON untuk AJAX Request
    // =========================================================================

    /** @test */
    public function removing_cart_item_via_ajax_returns_json()
    {
        $deck = $this->createDeck();

        $this->withSession([
            'cart' => [[
                'product_type'  => 'deck',
                'product_id'    => $deck->id,
                'quantity'      => 1,
                'unit_price'    => 350000.0,
                'customization' => null,
            ]],
        ]);

        $response = $this->deleteJson('/cart/0');

        $response->assertStatus(200)
                 ->assertJson(['success' => true, 'cart_count' => 0]);
    }

    // =========================================================================
    // TC-CART-017: Beberapa Produk Berbeda Bisa Ditambahkan ke Keranjang
    // =========================================================================

    /** @test */
    public function multiple_different_products_can_be_added_to_cart()
    {
        $deck     = $this->createDeck();
        $wheel    = $this->createWheel(); // includes durometer
        $truck    = $this->createTruck();
        $griptape = $this->createGriptape();

        $this->post('/deck/add-to-cart', [
            'deck_id' => $deck->id,
            'color'   => '#000',
            'effect'  => 'matte',
        ]);
        $this->post('/wheel/add-to-cart', ['wheel_id' => $wheel->id]);
        $this->post('/truck/add-to-cart', ['truck_id' => $truck->id, 'size' => '144']);
        $this->post('/griptape/add-to-cart', ['griptape_id' => $griptape->id]);

        $cart = session('cart');
        $this->assertCount(4, $cart);
    }

    // =========================================================================
    // TC-CART-018: Deck dengan Text Content Terlalu Panjang Ditolak (>30)
    // =========================================================================

    /** @test */
    public function deck_customization_with_too_long_text_fails_validation()
    {
        $deck = $this->createDeck();

        $response = $this->post('/deck/add-to-cart', [
            'deck_id'      => $deck->id,
            'text_content' => str_repeat('A', 31), // max:30
        ]);

        $response->assertSessionHasErrors('text_content');
    }
}
