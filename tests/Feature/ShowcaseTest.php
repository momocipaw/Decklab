<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Showcase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Blackbox Test: Showcase Feature
 *
 * Menguji halaman showcase, upload desain oleh tamu & customer,
 * dan fitur like/unlike berbasis session.
 */
class ShowcaseTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // Helper: Buat showcase yang sudah diapprove
    // =========================================================================

    private function createApprovedShowcase(array $attrs = []): Showcase
    {
        return Showcase::create(array_merge([
            'customer_id'  => null,
            'submitted_by' => 'Tester',
            'title'        => 'My Awesome Board',
            'image'        => 'showcases/test.jpg',
            'description'  => 'Test description',
            'likes'        => 0,
            'is_featured'  => false,
            'is_approved'  => true,
        ], $attrs));
    }

    // =========================================================================
    // TC-SHW-001: Halaman Showcase Dapat Diakses
    // =========================================================================

    /** @test */
    public function showcase_page_is_accessible_without_login()
    {
        $response = $this->get('/showcase');
        $response->assertStatus(200);
    }

    // =========================================================================
    // TC-SHW-002: Showcase Hanya Menampilkan Desain yang Diapprove
    // =========================================================================

    /** @test */
    public function showcase_page_only_shows_approved_entries()
    {
        $approved  = $this->createApprovedShowcase(['title' => 'Approved Board']);
        $pending   = Showcase::create([
            'submitted_by' => 'User',
            'title'        => 'Pending Board',
            'image'        => 'showcases/pending.jpg',
            'likes'        => 0,
            'is_featured'  => false,
            'is_approved'  => false,
        ]);

        $response = $this->get('/showcase');

        $response->assertSee('Approved Board');
        $response->assertDontSee('Pending Board');
    }

    // =========================================================================
    // TC-SHW-003: Tamu Berhasil Upload Desain (dengan submitted_by)
    // =========================================================================

    /** @test */
    public function guest_can_submit_showcase_with_submitted_by()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title'        => 'My Street Board',
            'image'        => UploadedFile::fake()->image('board.jpg', 800, 600),
            'description'  => 'Desain custom saya',
            'submitted_by' => 'Rizky',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('showcases', [
            'title'        => 'My Street Board',
            'submitted_by' => 'Rizky',
            'is_approved'  => false, // pending approval
        ]);
    }

    // =========================================================================
    // TC-SHW-004: Tamu Gagal Upload — submitted_by Kosong
    // =========================================================================

    /** @test */
    public function guest_showcase_upload_fails_without_submitted_by()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title' => 'Board Tanpa Nama',
            'image' => UploadedFile::fake()->image('board.jpg'),
        ]);

        $response->assertSessionHasErrors('submitted_by');
    }

    // =========================================================================
    // TC-SHW-005: Customer Login Berhasil Upload Desain (tanpa submitted_by)
    // =========================================================================

    /** @test */
    public function authenticated_customer_can_submit_showcase_without_submitted_by()
    {
        Storage::fake('public');

        $customer = Customer::factory()->create(['name' => 'Dina Pratiwi']);
        $this->actingAs($customer, 'customer');

        $response = $this->post('/showcase/upload', [
            'title'       => 'Dina Custom Board',
            'image'       => UploadedFile::fake()->image('board.jpg', 800, 600),
            'description' => 'Board keren milik Dina',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('showcases', [
            'title'        => 'Dina Custom Board',
            'submitted_by' => 'Dina Pratiwi',
            'customer_id'  => $customer->id,
            'is_approved'  => false,
        ]);
    }

    // =========================================================================
    // TC-SHW-006: Upload Gagal — Tidak Ada File Gambar
    // =========================================================================

    /** @test */
    public function showcase_upload_fails_without_image()
    {
        $response = $this->post('/showcase/upload', [
            'title'        => 'No Image Board',
            'submitted_by' => 'Rizky',
        ]);

        $response->assertSessionHasErrors('image');
    }

    // =========================================================================
    // TC-SHW-007: Upload Gagal — File Bukan Gambar
    // =========================================================================

    /** @test */
    public function showcase_upload_fails_with_non_image_file()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title'        => 'PDF Board',
            'image'        => UploadedFile::fake()->create('file.pdf', 100, 'application/pdf'),
            'submitted_by' => 'Rizky',
        ]);

        $response->assertSessionHasErrors('image');
    }

    // =========================================================================
    // TC-SHW-008: Upload Gagal — File Terlalu Besar (> 2MB)
    // =========================================================================

    /** @test */
    public function showcase_upload_fails_when_image_exceeds_2mb()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title'        => 'Giant Board',
            'image'        => UploadedFile::fake()->image('huge.jpg')->size(3000), // 3MB
            'submitted_by' => 'Rizky',
        ]);

        $response->assertSessionHasErrors('image');
    }

    // =========================================================================
    // TC-SHW-009: Upload Gagal — Judul Melebihi 100 Karakter
    // =========================================================================

    /** @test */
    public function showcase_upload_fails_when_title_exceeds_100_chars()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title'        => str_repeat('A', 101),
            'image'        => UploadedFile::fake()->image('board.jpg'),
            'submitted_by' => 'Rizky',
        ]);

        $response->assertSessionHasErrors('title');
    }

    // =========================================================================
    // TC-SHW-010: Upload Gagal — Deskripsi Melebihi 500 Karakter
    // =========================================================================

    /** @test */
    public function showcase_upload_fails_when_description_exceeds_500_chars()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title'        => 'Normal Title',
            'image'        => UploadedFile::fake()->image('board.jpg'),
            'description'  => str_repeat('X', 501),
            'submitted_by' => 'Rizky',
        ]);

        $response->assertSessionHasErrors('description');
    }

    // =========================================================================
    // TC-SHW-011: Upload Berhasil — Deskripsi Bersifat Opsional
    // =========================================================================

    /** @test */
    public function showcase_upload_succeeds_without_description()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title'        => 'Board Tanpa Deskripsi',
            'image'        => UploadedFile::fake()->image('board.jpg'),
            'submitted_by' => 'Budi',
        ]);

        $response->assertSessionDoesntHaveErrors('description');
        $this->assertDatabaseHas('showcases', ['title' => 'Board Tanpa Deskripsi']);
    }

    // =========================================================================
    // TC-SHW-012: Like Berhasil pada Showcase yang Diapprove
    // =========================================================================

    /** @test */
    public function user_can_like_an_approved_showcase()
    {
        $showcase = $this->createApprovedShowcase(['likes' => 0]);

        $response = $this->postJson("/showcase/{$showcase->id}/like");

        $response->assertStatus(200)
                 ->assertJson(['liked' => true, 'likes' => 1]);

        $this->assertDatabaseHas('showcases', [
            'id'    => $showcase->id,
            'likes' => 1,
        ]);
    }

    // =========================================================================
    // TC-SHW-013: Unlike Berhasil — Like Kedua Mengurangi Like
    // =========================================================================

    /** @test */
    public function user_can_unlike_a_previously_liked_showcase()
    {
        $showcase = $this->createApprovedShowcase(['likes' => 1]);

        // Simulasi sudah di-like sebelumnya
        $this->withSession(['showcase_likes' => [$showcase->id]]);

        $response = $this->postJson("/showcase/{$showcase->id}/like");

        $response->assertStatus(200)
                 ->assertJson(['liked' => false, 'likes' => 0]);
    }

    // =========================================================================
    // TC-SHW-014: Like Gagal pada Showcase yang Belum Diapprove (404)
    // =========================================================================

    /** @test */
    public function liking_unapproved_showcase_returns_404()
    {
        $pending = Showcase::create([
            'submitted_by' => 'Tester',
            'title'        => 'Pending',
            'image'        => 'showcases/pending.jpg',
            'likes'        => 0,
            'is_featured'  => false,
            'is_approved'  => false,
        ]);

        $response = $this->postJson("/showcase/{$pending->id}/like");

        $response->assertStatus(404);
    }

    // =========================================================================
    // TC-SHW-015: Like Showcase yang Tidak Existe (404)
    // =========================================================================

    /** @test */
    public function liking_nonexistent_showcase_returns_404()
    {
        $response = $this->postJson('/showcase/9999/like');

        $response->assertStatus(404);
    }

    // =========================================================================
    // TC-SHW-016: Upload Gagal — Title Kosong
    // =========================================================================

    /** @test */
    public function showcase_upload_fails_without_title()
    {
        Storage::fake('public');

        $response = $this->post('/showcase/upload', [
            'title'        => '',
            'image'        => UploadedFile::fake()->image('board.jpg'),
            'submitted_by' => 'Rizky',
        ]);

        $response->assertSessionHasErrors('title');
    }
}
