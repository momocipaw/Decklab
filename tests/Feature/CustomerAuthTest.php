<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Blackbox Test: Customer Authentication
 *
 * Menguji fitur registrasi, login, logout, dan middleware perlindungan
 * halaman customer tanpa melihat detail implementasi internal.
 */
class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // TC-AUTH-001: Registrasi Berhasil
    // =========================================================================

    /** @test */
    public function customer_can_register_with_valid_data()
    {
        $response = $this->post('/account/register', [
            'name'                  => 'Budi Santoso',
            'email'                 => 'budi@example.com',
            'password'              => 'Password123',
            'password_confirmation' => 'Password123',
            'phone'                 => '08123456789',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('customers', ['email' => 'budi@example.com']);
        $this->assertAuthenticated('customer');
    }

    // =========================================================================
    // TC-AUTH-002: Registrasi Gagal — Email Sudah Digunakan
    // =========================================================================

    /** @test */
    public function registration_fails_with_duplicate_email()
    {
        Customer::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post('/account/register', [
            'name'                  => 'User Baru',
            'email'                 => 'existing@example.com',
            'password'              => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('customer');
    }

    // =========================================================================
    // TC-AUTH-003: Registrasi Gagal — Password Tidak Cocok
    // =========================================================================

    /** @test */
    public function registration_fails_when_passwords_do_not_match()
    {
        $response = $this->post('/account/register', [
            'name'                  => 'Ana Putri',
            'email'                 => 'ana@example.com',
            'password'              => 'Password123',
            'password_confirmation' => 'WrongPassword',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest('customer');
    }

    // =========================================================================
    // TC-AUTH-004: Registrasi Gagal — Password Terlalu Pendek (< 8 karakter)
    // =========================================================================

    /** @test */
    public function registration_fails_when_password_too_short()
    {
        $response = $this->post('/account/register', [
            'name'                  => 'Cici Lestari',
            'email'                 => 'cici@example.com',
            'password'              => '123',
            'password_confirmation' => '123',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest('customer');
    }

    // =========================================================================
    // TC-AUTH-005: Registrasi Gagal — Field Name Kosong
    // =========================================================================

    /** @test */
    public function registration_fails_when_name_is_missing()
    {
        $response = $this->post('/account/register', [
            'name'                  => '',
            'email'                 => 'noname@example.com',
            'password'              => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertSessionHasErrors('name');
    }

    // =========================================================================
    // TC-AUTH-006: Login Berhasil
    // =========================================================================

    /** @test */
    public function customer_can_login_with_valid_credentials()
    {
        $customer = Customer::factory()->create([
            'email'    => 'login@example.com',
            'password' => bcrypt('Password123'),
        ]);

        $response = $this->post('/account/login', [
            'email'    => 'login@example.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($customer, 'customer');
    }

    // =========================================================================
    // TC-AUTH-007: Login Gagal — Password Salah
    // =========================================================================

    /** @test */
    public function login_fails_with_wrong_password()
    {
        Customer::factory()->create([
            'email'    => 'user@example.com',
            'password' => bcrypt('CorrectPassword'),
        ]);

        $response = $this->post('/account/login', [
            'email'    => 'user@example.com',
            'password' => 'WrongPassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('customer');
    }

    // =========================================================================
    // TC-AUTH-008: Login Gagal — Email Tidak Terdaftar
    // =========================================================================

    /** @test */
    public function login_fails_with_nonexistent_email()
    {
        $response = $this->post('/account/login', [
            'email'    => 'notregistered@example.com',
            'password' => 'SomePassword1',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('customer');
    }

    // =========================================================================
    // TC-AUTH-009: Logout Berhasil
    // =========================================================================

    /** @test */
    public function customer_can_logout()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->post('/account/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest('customer');
    }

    // =========================================================================
    // TC-AUTH-010: Halaman Login Ditampilkan untuk Tamu
    // =========================================================================

    /** @test */
    public function login_page_is_accessible_for_guests()
    {
        $response = $this->get('/account/login');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-AUTH-011: Halaman Register Ditampilkan untuk Tamu
    // =========================================================================

    /** @test */
    public function register_page_is_accessible_for_guests()
    {
        $response = $this->get('/account/register');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-AUTH-012: Customer yang Sudah Login Diredirect dari Login Page
    // =========================================================================

    /** @test */
    public function authenticated_customer_is_redirected_away_from_login_page()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->get('/account/login');
        $response->assertRedirect();
    }

    // =========================================================================
    // TC-AUTH-013: Customer yang Sudah Login Diredirect dari Register Page
    // =========================================================================

    /** @test */
    public function authenticated_customer_is_redirected_away_from_register_page()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'customer');

        $response = $this->get('/account/register');
        $response->assertRedirect();
    }

    // =========================================================================
    // TC-AUTH-014: Halaman Profil Membutuhkan Login
    // =========================================================================

    /** @test */
    public function profile_page_requires_authentication()
    {
        $response = $this->get('/account/profile');
        // Guard harus redirect ke halaman login customer
        $response->assertRedirect(route('customer.login'));
    }

    // =========================================================================
    // TC-AUTH-015: Halaman Orders Membutuhkan Login
    // =========================================================================

    /** @test */
    public function orders_page_requires_authentication()
    {
        $response = $this->get('/account/orders');
        // Guard harus redirect ke halaman login customer
        $response->assertRedirect(route('customer.login'));
    }
}
