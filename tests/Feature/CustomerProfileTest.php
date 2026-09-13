<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Blackbox Test: Customer Profile & Account Management
 *
 * Menguji update profil customer termasuk validasi field,
 * email unik, dan perlindungan halaman.
 */
class CustomerProfileTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // TC-PROF-001: Halaman Profil Dapat Diakses oleh Customer Login
    // =========================================================================

    /** @test */
    public function authenticated_customer_can_view_profile_page()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->get('/account/profile');

        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-PROF-002: Profil Berhasil Diperbarui — Data Valid
    // =========================================================================

    /** @test */
    public function customer_can_update_profile_with_valid_data()
    {
        $customer = Customer::factory()->create([
            'name'  => 'Nama Lama',
            'email' => 'lama@example.com',
            'phone' => '081000000000',
        ]);
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'          => 'Nama Baru',
            'email'         => 'baru@example.com',
            'phone'         => '089123456789',
            'address'       => 'Jl. Baru No. 5',
            'shipping_zone' => 'Bandung',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('customers', [
            'id'    => $customer->id,
            'name'  => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);
    }

    // =========================================================================
    // TC-PROF-003: Update Profil Gagal — Nama Kosong
    // =========================================================================

    /** @test */
    public function profile_update_fails_when_name_is_empty()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'  => '',
            'email' => $customer->email,
        ]);

        $response->assertSessionHasErrors('name');
    }

    // =========================================================================
    // TC-PROF-004: Update Profil Gagal — Email Tidak Valid
    // =========================================================================

    /** @test */
    public function profile_update_fails_with_invalid_email_format()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'  => 'Valid Name',
            'email' => 'bukan-email',
        ]);

        $response->assertSessionHasErrors('email');
    }

    // =========================================================================
    // TC-PROF-005: Update Profil Gagal — Email Sudah Dipakai Customer Lain
    // =========================================================================

    /** @test */
    public function profile_update_fails_when_email_belongs_to_another_customer()
    {
        $customer      = Customer::factory()->create(['email' => 'me@example.com']);
        $otherCustomer = Customer::factory()->create(['email' => 'other@example.com']);
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'  => 'Me',
            'email' => 'other@example.com', // sudah dipakai orang lain
        ]);

        $response->assertSessionHasErrors('email');
    }

    // =========================================================================
    // TC-PROF-006: Update Profil Berhasil — Email Sama (Tidak Unik Error)
    // =========================================================================

    /** @test */
    public function profile_update_succeeds_when_email_belongs_to_same_customer()
    {
        $customer = Customer::factory()->create(['email' => 'same@example.com']);
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'  => 'Updated Name',
            'email' => 'same@example.com', // email sendiri
        ]);

        $response->assertSessionDoesntHaveErrors('email');
        $this->assertDatabaseHas('customers', [
            'id'   => $customer->id,
            'name' => 'Updated Name',
        ]);
    }

    // =========================================================================
    // TC-PROF-007: Update Profil — Nomor Telepon Opsional
    // =========================================================================

    /** @test */
    public function profile_update_succeeds_without_phone()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'  => 'No Phone Person',
            'email' => $customer->email,
            'phone' => '',
        ]);

        $response->assertSessionDoesntHaveErrors('phone');
    }

    // =========================================================================
    // TC-PROF-008: Update Profil — Nomor Telepon Melebihi 20 Karakter Ditolak
    // =========================================================================

    /** @test */
    public function profile_update_fails_when_phone_exceeds_20_chars()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'  => 'Long Phone',
            'email' => $customer->email,
            'phone' => str_repeat('0', 21), // max:20
        ]);

        $response->assertSessionHasErrors('phone');
    }

    // =========================================================================
    // TC-PROF-009: Update Profil — Alamat Opsional
    // =========================================================================

    /** @test */
    public function profile_update_succeeds_without_address()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'    => 'No Address',
            'email'   => $customer->email,
            'address' => '',
        ]);

        $response->assertSessionDoesntHaveErrors('address');
    }

    // =========================================================================
    // TC-PROF-010: Tamu Tidak Bisa Mengakses Update Profil (Redirect Login)
    // =========================================================================

    /** @test */
    public function guest_cannot_update_profile()
    {
        $response = $this->put('/account/profile', [
            'name'  => 'Attacker',
            'email' => 'attacker@example.com',
        ]);

        // Guard redirect ke halaman login customer
        $response->assertRedirect(route('customer.login'));
    }

    // =========================================================================
    // TC-PROF-011: Nama Melebihi 255 Karakter Ditolak
    // =========================================================================

    /** @test */
    public function profile_update_fails_when_name_exceeds_255_chars()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->put('/account/profile', [
            'name'  => str_repeat('A', 256),
            'email' => $customer->email,
        ]);

        $response->assertSessionHasErrors('name');
    }
}
