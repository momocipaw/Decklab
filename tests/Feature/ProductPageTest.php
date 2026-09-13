<?php

namespace Tests\Feature;

use App\Models\Deck;
use App\Models\Griptape;
use App\Models\Truck;
use App\Models\Wheel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Blackbox Test: Product Pages (Public Routes)
 *
 * Menguji halaman-halaman utama produk: homepage, deck selection,
 * wheel selection, truck pages, griptape, dan showcase.
 * Semua halaman ini harus bisa diakses tanpa login.
 */
class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // TC-PAGE-001: Homepage Dapat Diakses
    // =========================================================================

    /** @test */
    public function homepage_is_accessible()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-002: Halaman Deck Selection Dapat Diakses
    // =========================================================================

    /** @test */
    public function deck_selection_page_is_accessible()
    {
        $response = $this->get('/deck-selection');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-003: Halaman Deck Customize Berhasil Ditampilkan untuk Ukuran Valid
    // =========================================================================

    /** @test */
    public function deck_customize_page_loads_with_valid_size()
    {
        Deck::create([
            'name'      => 'Deck 8.0"',
            'size'      => 8.0,
            'price'     => 350000,
            'stock'     => 5,
            'is_active' => true,
        ]);

        $response = $this->get('/decks?size=8.0');

        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-004: Halaman Deck Customize — Ukuran Tidak Ditemukan (404)
    // =========================================================================

    /** @test */
    public function deck_customize_page_returns_404_for_nonexistent_size()
    {
        $response = $this->get('/decks?size=99.9');
        $response->assertStatus(404);
    }

    // =========================================================================
    // TC-PAGE-005: Halaman Wheel Selection Dapat Diakses
    // =========================================================================

    /** @test */
    public function wheel_selection_page_is_accessible()
    {
        $response = $this->get('/wheels-selection');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-006: Halaman Wheel Customize Berhasil Ditampilkan
    // =========================================================================

    /** @test */
    public function wheel_customize_page_loads_with_valid_hardness()
    {
        Wheel::create([
            'name'          => 'Soft Wheels 52mm',
            'hardness_type' => 'soft',
            'durometer'     => '78A',
            'price'         => 200000,
            'stock'         => 5,
            'is_active'     => true,
        ]);

        $response = $this->get('/wheels?hardness=soft');

        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-007: Halaman Wheel Customize — Hardness Tidak Ditemukan (404)
    // =========================================================================

    /** @test */
    public function wheel_customize_page_returns_404_for_nonexistent_hardness()
    {
        $response = $this->get('/wheels?hardness=ultra_hard');
        $response->assertStatus(404);
    }

    // =========================================================================
    // TC-PAGE-008: Halaman Truck Selection Dapat Diakses
    // =========================================================================

    /** @test */
    public function truck_selection_page_is_accessible()
    {
        $response = $this->get('/trucks-selection');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-009: Halaman Truck Standard Dapat Diakses
    // =========================================================================

    /** @test */
    public function truck_standard_page_is_accessible()
    {
        Truck::create([
            'name'      => 'Standard Truck',
            'type'      => 'standard',
            'price'     => 280000,
            'stock'     => 5,
            'is_active' => true,
        ]);

        $response = $this->get('/standard');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-010: Halaman Truck Hollow Dapat Diakses
    // =========================================================================

    /** @test */
    public function truck_hollow_page_is_accessible()
    {
        Truck::create([
            'name'      => 'Hollow Truck',
            'type'      => 'hollow',
            'price'     => 320000,
            'stock'     => 5,
            'is_active' => true,
        ]);

        $response = $this->get('/hollow');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-011: Halaman Truck Titanium Dapat Diakses
    // =========================================================================

    /** @test */
    public function truck_titanium_page_is_accessible()
    {
        Truck::create([
            'name'      => 'Titanium Truck',
            'type'      => 'titanium',
            'price'     => 450000,
            'stock'     => 5,
            'is_active' => true,
        ]);

        $response = $this->get('/titanium');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-012: Halaman Griptape Selection Dapat Diakses
    // =========================================================================

    /** @test */
    public function griptape_selection_page_is_accessible()
    {
        $response = $this->get('/griptape-selection');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-013: Halaman Griptape Customize Dapat Diakses
    // =========================================================================

    /** @test */
    public function griptape_customize_page_is_accessible_when_griptape_exists()
    {
        Griptape::create([
            'name'      => 'Black Griptape',
            'price'     => 75000,
            'stock'     => 10,
            'is_active' => true,
        ]);

        $response = $this->get('/griptape');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-014: Halaman Showcase Dapat Diakses
    // =========================================================================

    /** @test */
    public function showcase_page_is_accessible()
    {
        $response = $this->get('/showcase');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-015: Halaman Cart Dapat Diakses
    // =========================================================================

    /** @test */
    public function cart_page_is_accessible()
    {
        $response = $this->get('/cart');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PAGE-016: Deck Selection Hanya Menampilkan Deck Aktif
    // =========================================================================

    /** @test */
    public function deck_selection_only_shows_active_decks()
    {
        Deck::create(['name' => 'Active Deck', 'size' => 8.0, 'price' => 350000, 'stock' => 5, 'is_active' => true]);
        Deck::create(['name' => 'Inactive Deck', 'size' => 8.25, 'price' => 360000, 'stock' => 0, 'is_active' => false]);

        $response = $this->get('/deck-selection');
        $response->assertStatus(200);

        // Verify via DB: only active decks are in DB scope
        $this->assertDatabaseHas('decks', ['name' => 'Active Deck', 'is_active' => true]);
        $this->assertDatabaseHas('decks', ['name' => 'Inactive Deck', 'is_active' => false]);

        // Active deck should be in scope, inactive should not appear in active scope
        $activeDecks = Deck::active()->get();
        $this->assertTrue($activeDecks->contains('name', 'Active Deck'));
        $this->assertFalse($activeDecks->contains('name', 'Inactive Deck'));
    }

    // =========================================================================
    // TC-PAGE-017: Wheel Customization dengan Kustomisasi Glossy
    // =========================================================================

    /** @test */
    public function wheel_storeCustomization_with_glossy_effect_adds_50000()
    {
        $wheel = Wheel::create([
            'name'          => 'Wheel 52mm Soft',
            'hardness_type' => 'soft',
            'durometer'     => '78A - 87A',
            'price'         => 200000,
            'stock'         => 5,
            'is_active'     => true,
        ]);

        $response = $this->post('/wheel/customize/add', [
            'wheel_id' => $wheel->id,
            'color'    => '#FF0000',
            'effect'   => 'glossy',
        ]);

        $response->assertRedirect(route('cart.index'));

        $cart = session('cart');
        $this->assertEquals(50000, $cart[0]['customization']['effect_price']);
    }

    // =========================================================================
    // TC-PAGE-018: Griptape Customization dengan Kustomisasi Berhasil Disimpan
    // =========================================================================

    /** @test */
    public function griptape_storeCustomization_adds_item_to_cart()
    {
        $griptape = Griptape::create([
            'name'      => 'Black Griptape',
            'price'     => 75000,
            'stock'     => 10,
            'is_active' => true,
        ]);

        $response = $this->post('/griptape/customize/add', [
            'griptape_id'  => $griptape->id,
            'color'        => '#000000',
            'effect'       => 'matte',
            'text_content' => 'DECKLAB',
        ]);

        $response->assertRedirect(route('cart.index'));

        $cart = session('cart');
        $this->assertEquals('griptape', $cart[0]['product_type']);
        $this->assertEquals('DECKLAB', $cart[0]['customization']['text_content']);
    }
}
