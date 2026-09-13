<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Blackbox Test: Order Management
 *
 * Menguji halaman konfirmasi order, upload bukti pembayaran,
 * dan halaman status order.
 */
class OrderTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // Helper: Buat order lengkap dengan payment
    // =========================================================================

    private function createOrder(array $attrs = []): Order
    {
        $order = Order::create(array_merge([
            'order_number'        => 'DL-' . now()->format('Ymd') . '-0001',
            'customer_id'         => null,
            'customer_name'       => 'Test Customer',
            'customer_email'      => 'test@example.com',
            'customer_phone'      => '08123456789',
            'status'              => 'pending',
            'subtotal'            => 350000,
            'shipping_cost'       => 25000,
            'total'               => 375000,
            'payment_method'      => 'bank_transfer',
            'bank_destination'    => 'mandiri',
            'payment_status'      => 'unpaid',
            'shipping_address'    => 'Jl. Test No. 1',
            'shipping_zone'       => 'Jakarta',
            'destination_city_id' => 153,
            'courier'             => 'JNE',
            'shipping_service'    => 'REG',
            'shipping_etd'        => '2-3 hari',
        ], $attrs));

        Payment::create([
            'order_id'         => $order->id,
            'method'           => 'bank_transfer',
            'bank_destination' => $order->bank_destination,
            'amount'           => $order->total,
            'status'           => 'pending',
        ]);

        return $order;
    }

    // =========================================================================
    // TC-ORD-001: Halaman Konfirmasi Order Dapat Diakses
    // =========================================================================

    /** @test */
    public function order_confirmation_page_is_accessible_with_valid_order_number()
    {
        $order = $this->createOrder();

        $response = $this->get("/order/{$order->order_number}/confirmation");

        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-ORD-002: Halaman Konfirmasi Menampilkan Data Order yang Benar
    // =========================================================================

    /** @test */
    public function order_confirmation_page_shows_correct_order_data()
    {
        $order = $this->createOrder(['customer_name' => 'Budi Santoso']);

        $response = $this->get("/order/{$order->order_number}/confirmation");

        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee($order->order_number);
    }

    // =========================================================================
    // TC-ORD-003: Halaman Konfirmasi — Order Tidak Ditemukan (404)
    // =========================================================================

    /** @test */
    public function order_confirmation_returns_404_for_nonexistent_order()
    {
        $response = $this->get('/order/DL-INVALID-9999/confirmation');

        $response->assertStatus(404);
    }

    // =========================================================================
    // TC-ORD-004: Upload Bukti Pembayaran Berhasil
    // =========================================================================

    /** @test */
    public function upload_payment_proof_succeeds_with_valid_data()
    {
        Storage::fake('public');

        $order = $this->createOrder();

        $response = $this->post("/order/{$order->order_number}/upload-proof", [
            'proof_image' => UploadedFile::fake()->image('bukti.jpg', 800, 600),
            'sender_bank' => 'BCA',
            'sender_name' => 'Andi Wijaya',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Payment status harus terupdate
        $this->assertDatabaseHas('payments', [
            'order_id'     => $order->id,
            'bank_name'    => 'BCA',
            'account_name' => 'Andi Wijaya',
        ]);

        // Order payment_status harus berubah ke 'paid'
        $this->assertDatabaseHas('orders', [
            'id'             => $order->id,
            'payment_status' => 'paid',
        ]);
    }

    // =========================================================================
    // TC-ORD-005: Upload Bukti Gagal — Tidak Ada File
    // =========================================================================

    /** @test */
    public function upload_payment_proof_fails_without_image_file()
    {
        $order = $this->createOrder();

        $response = $this->post("/order/{$order->order_number}/upload-proof", [
            'sender_bank' => 'BCA',
            'sender_name' => 'Andi Wijaya',
        ]);

        $response->assertSessionHasErrors('proof_image');
    }

    // =========================================================================
    // TC-ORD-006: Upload Bukti Gagal — File Bukan Gambar
    // =========================================================================

    /** @test */
    public function upload_payment_proof_fails_with_non_image_file()
    {
        Storage::fake('public');

        $order = $this->createOrder();

        $response = $this->post("/order/{$order->order_number}/upload-proof", [
            'proof_image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            'sender_bank' => 'BCA',
            'sender_name' => 'Andi',
        ]);

        $response->assertSessionHasErrors('proof_image');
    }

    // =========================================================================
    // TC-ORD-007: Upload Bukti Gagal — File Terlalu Besar (> 2MB)
    // =========================================================================

    /** @test */
    public function upload_payment_proof_fails_when_file_exceeds_2mb()
    {
        Storage::fake('public');

        $order = $this->createOrder();

        $response = $this->post("/order/{$order->order_number}/upload-proof", [
            'proof_image' => UploadedFile::fake()->image('big.jpg')->size(3000), // 3MB
            'sender_bank' => 'BCA',
            'sender_name' => 'Andi',
        ]);

        $response->assertSessionHasErrors('proof_image');
    }

    // =========================================================================
    // TC-ORD-008: Upload Bukti Gagal — sender_bank Kosong
    // =========================================================================

    /** @test */
    public function upload_payment_proof_fails_when_sender_bank_is_missing()
    {
        Storage::fake('public');

        $order = $this->createOrder();

        $response = $this->post("/order/{$order->order_number}/upload-proof", [
            'proof_image' => UploadedFile::fake()->image('bukti.jpg'),
            'sender_bank' => '',
            'sender_name' => 'Andi',
        ]);

        $response->assertSessionHasErrors('sender_bank');
    }

    // =========================================================================
    // TC-ORD-009: Upload Bukti Gagal — sender_name Kosong
    // =========================================================================

    /** @test */
    public function upload_payment_proof_fails_when_sender_name_is_missing()
    {
        Storage::fake('public');

        $order = $this->createOrder();

        $response = $this->post("/order/{$order->order_number}/upload-proof", [
            'proof_image' => UploadedFile::fake()->image('bukti.jpg'),
            'sender_bank' => 'Mandiri',
            'sender_name' => '',
        ]);

        $response->assertSessionHasErrors('sender_name');
    }

    // =========================================================================
    // TC-ORD-010: Halaman Status Order Dapat Diakses
    // =========================================================================

    /** @test */
    public function order_status_page_is_accessible_with_valid_order_number()
    {
        $order = $this->createOrder();

        $response = $this->get("/order/{$order->order_number}/status");

        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-ORD-011: Halaman Status Order — Tidak Ditemukan (404)
    // =========================================================================

    /** @test */
    public function order_status_returns_404_for_nonexistent_order()
    {
        $response = $this->get('/order/DL-INVALID-0000/status');

        $response->assertStatus(404);
    }

    // =========================================================================
    // TC-ORD-012: Halaman Status Order Menampilkan Status Pesanan
    // =========================================================================

    /** @test */
    public function order_status_page_shows_order_status()
    {
        $order = $this->createOrder(['status' => 'pending']);

        $response = $this->get("/order/{$order->order_number}/status");

        $response->assertStatus(200);
        // Halaman harus menampilkan info order number
        $response->assertSee($order->order_number);
    }

    // =========================================================================
    // TC-ORD-013: Customer Dapat Melihat Riwayat Order Miliknya
    // =========================================================================

    /** @test */
    public function authenticated_customer_can_view_their_orders()
    {
        $customer = Customer::factory()->create();
        $order    = $this->createOrder(['customer_id' => $customer->id]);

        $this->actingAs($customer, 'customer');

        $response = $this->get('/account/orders');

        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-ORD-014: Tamu Tidak Dapat Mengakses Halaman Riwayat Order
    // =========================================================================

    /** @test */
    public function guest_cannot_access_order_history_page()
    {
        $response = $this->get('/account/orders');
        // Guard redirect ke halaman login customer
        $response->assertRedirect(route('customer.login'));
    }

    // =========================================================================
    // TC-ORD-015: Nomor Order Unik per Hari
    // =========================================================================

    /** @test */
    public function order_number_increments_correctly_for_multiple_orders()
    {
        $prefix = 'DL-' . now()->format('Ymd') . '-';

        $first  = Order::generateOrderNumber();
        $this->assertEquals($prefix . '0001', $first);

        // Simulasi order pertama sudah ada
        Order::create([
            'order_number' => $first,
            'customer_name'  => 'A',
            'customer_email' => 'a@example.com',
            'customer_phone' => '081',
            'status' => 'pending',
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'total' => 100000,
            'payment_method' => 'bank_transfer',
            'bank_destination' => 'bca',
            'payment_status' => 'unpaid',
            'shipping_address' => 'Jl. A',
            'shipping_zone' => 'Jakarta',
            'destination_city_id' => 1,
            'courier' => 'JNE',
            'shipping_service' => 'REG',
            'shipping_etd' => '-',
        ]);

        $second = Order::generateOrderNumber();
        $this->assertEquals($prefix . '0002', $second);
    }
}
