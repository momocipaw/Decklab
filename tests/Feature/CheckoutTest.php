<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Deck;
use App\Models\Griptape;
use App\Models\Order;
use App\Models\Truck;
use App\Models\Wheel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Blackbox Test: Checkout Process
 *
 * Menguji proses checkout dari keranjang ke pembuatan order,
 * validasi field, dan penanganan keranjang kosong.
 */
class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // Helper: Siapkan session cart dengan satu deck
    // =========================================================================

    private function withCartSession(array $cartItems = []): static
    {
        if (empty($cartItems)) {
            $deck = Deck::create([
                'name'      => 'Test Deck',
                'size'      => 8.0,
                'price'     => 350000,
                'stock'     => 10,
                'is_active' => true,
            ]);

            $cartItems = [[
                'product_type'  => 'deck',
                'product_id'    => $deck->id,
                'quantity'      => 1,
                'unit_price'    => 350000.0,
                'customization' => ['color' => '#FF0000', 'effect' => 'matte', 'effect_price' => 0],
            ]];
        }

        return $this->withSession(['cart' => $cartItems]);
    }

    /**
     * Data checkout valid (RajaOngkir akan di-mock / diabaikan jika gagal konek).
     */
    private function validCheckoutData(array $overrides = []): array
    {
        return array_merge([
            'customer_name'       => 'Andi Kurniawan',
            'customer_email'      => 'andi@example.com',
            'customer_phone'      => '081234567890',
            'shipping_address'    => 'Jl. Merdeka No. 10, Jakarta Pusat',
            'shipping_zone'       => 'Jakarta Pusat',
            'destination_city_id' => 153, // Jakarta Pusat (RajaOngkir ID)
            'courier'             => 'jne',
            'shipping_service'    => 'REG',
            'delivery_notes'      => 'Tolong dikemas dengan aman',
            'bank_destination'    => 'mandiri',
        ], $overrides);
    }

    // =========================================================================
    // TC-CHK-001: Checkout Berhasil — Order Dibuat di Database
    // =========================================================================

    /** @test */
    public function checkout_creates_an_order_in_database()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData());

        $this->assertDatabaseHas('orders', [
            'customer_name'  => 'Andi Kurniawan',
            'customer_email' => 'andi@example.com',
            'payment_status' => 'unpaid',
            'status'         => 'pending',
        ]);

        // Cart harus dikosongkan setelah checkout
        $this->assertEmpty(session('cart'));
    }

    // =========================================================================
    // TC-CHK-002: Checkout Berhasil — Redirect ke Halaman Konfirmasi
    // =========================================================================

    /** @test */
    public function checkout_redirects_to_order_confirmation_page()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData());

        // Harus redirect ke URL order confirmation
        $response->assertRedirectContains('/confirmation');
    }

    // =========================================================================
    // TC-CHK-003: Checkout Gagal — Keranjang Kosong
    // =========================================================================

    /** @test */
    public function checkout_fails_when_cart_is_empty()
    {
        $response = $this->withSession(['cart' => []])
                         ->post('/checkout', $this->validCheckoutData());

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    // =========================================================================
    // TC-CHK-004: Checkout Gagal — customer_name Kosong
    // =========================================================================

    /** @test */
    public function checkout_fails_when_customer_name_is_missing()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'customer_name' => '',
        ]));

        $response->assertSessionHasErrors('customer_name');
    }

    // =========================================================================
    // TC-CHK-005: Checkout Gagal — Email Tidak Valid
    // =========================================================================

    /** @test */
    public function checkout_fails_with_invalid_email()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'customer_email' => 'bukan-email',
        ]));

        $response->assertSessionHasErrors('customer_email');
    }

    // =========================================================================
    // TC-CHK-006: Checkout Gagal — Nomor Telepon Kosong
    // =========================================================================

    /** @test */
    public function checkout_fails_when_phone_is_missing()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'customer_phone' => '',
        ]));

        $response->assertSessionHasErrors('customer_phone');
    }

    // =========================================================================
    // TC-CHK-007: Checkout Gagal — Alamat Pengiriman Kosong
    // =========================================================================

    /** @test */
    public function checkout_fails_when_shipping_address_is_missing()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'shipping_address' => '',
        ]));

        $response->assertSessionHasErrors('shipping_address');
    }

    // =========================================================================
    // TC-CHK-008: Checkout Gagal — destination_city_id Tidak Ada
    // =========================================================================

    /** @test */
    public function checkout_fails_when_destination_city_id_is_missing()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'destination_city_id' => '',
        ]));

        $response->assertSessionHasErrors('destination_city_id');
    }

    // =========================================================================
    // TC-CHK-009: Checkout Gagal — destination_city_id = 0 (min:1)
    // =========================================================================

    /** @test */
    public function checkout_fails_when_destination_city_id_is_zero()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'destination_city_id' => 0,
        ]));

        $response->assertSessionHasErrors('destination_city_id');
    }

    // =========================================================================
    // TC-CHK-010: Checkout Gagal — Bank Tidak Valid
    // =========================================================================

    /** @test */
    public function checkout_fails_with_invalid_bank_destination()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'bank_destination' => 'paypal', // hanya mandiri, bca, bri
        ]));

        $response->assertSessionHasErrors('bank_destination');
    }

    // =========================================================================
    // TC-CHK-011: Checkout — Semua Bank Valid Diterima (mandiri, bca, bri)
    // =========================================================================

    /** @test */
    public function checkout_accepts_all_valid_bank_destinations()
    {
        foreach (['mandiri', 'bca', 'bri'] as $bank) {
            $this->withCartSession();

            $response = $this->post('/checkout', $this->validCheckoutData([
                'bank_destination' => $bank,
            ]));

            // Harus tidak ada error pada bank_destination
            $this->assertFalse(
                session()->has('errors') && session('errors')->hasBag('default') &&
                session('errors')->getBag('default')->has('bank_destination'),
                "Bank '{$bank}' seharusnya valid"
            );
        }
    }

    // =========================================================================
    // TC-CHK-012: Checkout Gagal — Courier Tidak Ada
    // =========================================================================

    /** @test */
    public function checkout_fails_when_courier_is_missing()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'courier' => '',
        ]));

        $response->assertSessionHasErrors('courier');
    }

    // =========================================================================
    // TC-CHK-013: Checkout Gagal — Shipping Service Tidak Ada
    // =========================================================================

    /** @test */
    public function checkout_fails_when_shipping_service_is_missing()
    {
        $this->withCartSession();

        $response = $this->post('/checkout', $this->validCheckoutData([
            'shipping_service' => '',
        ]));

        $response->assertSessionHasErrors('shipping_service');
    }

    // =========================================================================
    // TC-CHK-014: Checkout — Delivery Notes Bersifat Opsional
    // =========================================================================

    /** @test */
    public function checkout_succeeds_without_delivery_notes()
    {
        $this->withCartSession();

        $data = $this->validCheckoutData();
        unset($data['delivery_notes']);

        $response = $this->post('/checkout', $data);

        // Tidak ada error validasi pada delivery_notes
        $this->assertDatabaseHas('orders', ['customer_email' => 'andi@example.com']);
    }

    // =========================================================================
    // TC-CHK-015: Order Number Dibuat Sesuai Format DL-YYYYMMDD-XXXX
    // =========================================================================

    /** @test */
    public function order_number_follows_correct_format()
    {
        $this->withCartSession();

        $this->post('/checkout', $this->validCheckoutData());

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertMatchesRegularExpression('/^DL-\d{8}-\d{4}$/', $order->order_number);
    }

    // =========================================================================
    // TC-CHK-016: Checkout Customer Login — customer_id Tersimpan di Order
    // =========================================================================

    /** @test */
    public function checkout_as_logged_in_customer_saves_customer_id()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');
        $this->withCartSession();

        $this->post('/checkout', $this->validCheckoutData([
            'customer_name'  => $customer->name,
            'customer_email' => $customer->email,
        ]));

        $this->assertDatabaseHas('orders', [
            'customer_id'    => $customer->id,
            'customer_email' => $customer->email,
        ]);
    }

    // =========================================================================
    // TC-CHK-017: Checkout Tamu — customer_id Null di Order
    // =========================================================================

    /** @test */
    public function checkout_as_guest_saves_null_customer_id()
    {
        $this->withCartSession();

        $this->post('/checkout', $this->validCheckoutData());

        $order = Order::first();
        $this->assertNull($order->customer_id);
    }

    // =========================================================================
    // TC-CHK-018: Payment Record Dibuat Setelah Checkout
    // =========================================================================

    /** @test */
    public function checkout_creates_a_payment_record()
    {
        $this->withCartSession();

        $this->post('/checkout', $this->validCheckoutData([
            'bank_destination' => 'bca',
        ]));

        $this->assertDatabaseHas('payments', [
            'method'           => 'bank_transfer',
            'bank_destination' => 'bca',
            'status'           => 'pending',
        ]);
    }

    // =========================================================================
    // TC-CHK-019: Order Items Dibuat Sesuai Jumlah Item di Cart
    // =========================================================================

    /** @test */
    public function checkout_creates_order_items_matching_cart_contents()
    {
        $deck  = Deck::create(['name' => 'D1', 'size' => 8.0, 'price' => 350000, 'stock' => 5, 'is_active' => true]);
        $wheel = Wheel::create(['name' => 'W1', 'hardness_type' => 'soft', 'durometer' => '78A', 'price' => 200000, 'stock' => 5, 'is_active' => true]);

        $this->withSession([
            'cart' => [
                ['product_type' => 'deck',  'product_id' => $deck->id,  'quantity' => 1, 'unit_price' => 350000.0, 'customization' => null],
                ['product_type' => 'wheel', 'product_id' => $wheel->id, 'quantity' => 2, 'unit_price' => 200000.0, 'customization' => null],
            ],
        ]);

        $this->post('/checkout', $this->validCheckoutData());

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertCount(2, $order->items);
    }
}
