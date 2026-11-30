<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Permohonan;
use App\Models\User;
use App\Models\ProfilSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class PermohonanFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_pengajuan_permohonan_dapat_diakses(): void
    {
        $response = $this->get('/ajukan-permohonan');
        $response->assertStatus(200);
        $response->assertSee('Formulir Permohonan Informasi');
    }

    public function test_pengajuan_permohonan_berhasil_dan_nomor_registrasi_terbit(): void
    {
        Mail::fake();
        Storage::fake('local');

        $payload = [
            'kategori' => 'perorangan',
            'nik_identitas' => '3578012345670001',
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'nomor_telepon' => '081234567890',
            'rincian_informasi' => 'Permintaan data anggaran pemuda dan olahraga tahun 2025',
            'tujuan_penggunaan' => 'Penelitian tesis akademis',
            'file_pendukung' => UploadedFile::fake()->create('ktp_budi.pdf', 500, 'application/pdf'),
        ];

        $response = $this->post('/ajukan-permohonan', $payload);

        $response->assertSessionHas('success');
        $response->assertSessionHas('nomor_registrasi');

        $this->assertDatabaseHas('permohonans', [
            'nik_identitas' => '3578012345670001',
            'email' => 'budi.santoso@example.com',
            'nama_lengkap' => 'Budi Santoso',
        ]);
    }

    public function test_verifikasi_ganda_lacak_permohonan_bekerja_dengan_aman(): void
    {
        Storage::fake('local');
        $permohonan = Permohonan::create([
            'nomor_registrasi' => Permohonan::generateNomorRegistrasi(),
            'kategori' => 'perorangan',
            'nik_identitas' => '3578998877660002',
            'nama_lengkap' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'nomor_telepon' => '081299887766',
            'rincian_informasi' => 'Rincian data sarana olahraga',
            'tujuan_penggunaan' => 'Informasi umum',
            'file_pendukung' => 'dokumen_permohonan/dummy.pdf',
            'status' => 'diproses',
        ]);

        // Coba verifikasi dengan NIK salah
        $failResponse = $this->post('/lacak-permohonan', [
            'nomor' => $permohonan->nomor_registrasi,
            'nik' => '3578000000000000', // NIK salah
        ]);
        $failResponse->assertSessionHas('authError');

        // Verifikasi dengan No. Reg + NIK benar
        $successResponse = $this->post('/lacak-permohonan', [
            'nomor' => $permohonan->nomor_registrasi,
            'nik' => '3578998877660002',
        ]);
        $successResponse->assertRedirect('/lacak-permohonan');
        $successResponse->assertSessionHas('lacak_verified_permohonan_id', $permohonan->id);
    }

    public function test_unduh_berkas_jawaban_ditolak_tanpa_verifikasi(): void
    {
        Storage::fake('local');
        $permohonan = Permohonan::create([
            'nomor_registrasi' => Permohonan::generateNomorRegistrasi(),
            'kategori' => 'perorangan',
            'nik_identitas' => '3578112233440003',
            'nama_lengkap' => 'Ahmad Dahlan',
            'email' => 'ahmad@example.com',
            'nomor_telepon' => '081311223344',
            'rincian_informasi' => 'Dokumen rekapitulasi data',
            'tujuan_penggunaan' => 'Kajian publik',
            'file_pendukung' => 'dokumen_permohonan/ktp.pdf',
            'file_jawaban' => 'jawaban_permohonan/jawaban.pdf',
            'status' => 'selesai',
        ]);

        // Publik mencoba mengunduh tanpa session verifikasi -> Wajib 403 Forbidden
        $response = $this->get("/permohonan/{$permohonan->id}/download-jawaban");
        $response->assertStatus(403);
    }

    public function test_halaman_standar_layanan_dan_dip_dapat_diakses(): void
    {
        $routes = [
            '/informasi/dip-terpadu',
            '/standar-layanan/prosedur-dan-biaya',
            '/standar-layanan/hak-dan-kewajiban',
            '/standar-layanan/faq',
            '/standar-layanan/kontak-dan-lokasi',
            '/forgot-password',
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_pembatasan_hak_akses_audit_log_dan_cms_profil(): void
    {
        $operator = User::create([
            'name' => 'Operator Uji',
            'email' => 'operator.uji@example.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        $superadmin = User::create([
            'name' => 'Superadmin Uji',
            'email' => 'superadmin.uji@example.com',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
        ]);

        // Operator ditolak (403) untuk audit-logs, namun diizinkan (200) untuk kelola konten profil website
        $this->actingAs($operator)->get('/admin/audit-logs')->assertStatus(403);
        $this->actingAs($operator)->get('/admin/profil-setting')->assertStatus(200);

        // Superadmin diizinkan (200)
        $this->actingAs($superadmin)->get('/admin/audit-logs')->assertStatus(200);
        $this->actingAs($superadmin)->get('/admin/profil-setting')->assertStatus(200);
    }

    public function test_admin_dapat_mengubah_gambar_struktur_organisasi(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Konten',
            'email' => 'admin.konten@example.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        $fileGambar = UploadedFile::fake()->image('bagan_baru.png', 800, 600);

        $response = $this->actingAs($admin)->put('/admin/profil-setting/struktur', [
            'judul' => 'Bagan Struktur PPID 2026 Terbaru',
            'konten' => 'Penjelasan alur koordinasi kepemudaan',
            'gambar' => $fileGambar,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('profil_settings', [
            'key' => 'struktur',
            'judul' => 'Bagan Struktur PPID 2026 Terbaru',
        ]);

        $setting = ProfilSetting::where('key', 'struktur')->first();
        $this->assertNotNull($setting->gambar);
        Storage::disk('public')->assertExists($setting->gambar);

        // Halaman publik menampilkan judul dan gambar baru
        $this->get('/profil/struktur-organisasi')
            ->assertStatus(200)
            ->assertSee('Bagan Struktur PPID 2026 Terbaru');
    }

    public function test_admin_dashboard_dan_keberatan_dapat_diakses_oleh_admin(): void
    {
        $admin = User::create([
            'name' => 'Admin PPID',
            'email' => 'admin.ppid@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/keberatan')->assertStatus(200);
    }

    public function test_update_status_permohonan_ke_selesai_berhasil_meskipun_nomor_telepon_null(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin.test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $permohonan = Permohonan::create([
            'nama_lengkap' => 'Pemohon Lama',
            'nik_identitas' => '3578010101900001',
            'email' => 'pemohon.lama@example.com',
            'nomor_telepon' => null, // nomor telepon null
            'nomor_registrasi' => 'REG-PPID-TEST-001',
            'kategori' => 'perorangan',
            'rincian_informasi' => 'Uji coba permohonan',
            'tujuan_penggunaan' => 'Penelitian',
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($admin)->put("/admin/permohonan/{$permohonan->id}/status", [
            'status' => 'selesai',
            'catatan_admin' => 'Informasi telah siap diberikan.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('permohonans', [
            'id' => $permohonan->id,
            'status' => 'selesai',
            'catatan_admin' => 'Informasi telah siap diberikan.',
        ]);
        $this->assertSame('3578********0001', $permohonan->masked_nik);
    }

    public function test_whitelist_key_profil_dan_pembatasan_destroy_superadmin(): void
    {
        $operator = User::create([
            'name' => 'Operator Konten',
            'email' => 'op.konten@example.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        $superadmin = User::create([
            'name' => 'Superadmin Konten',
            'email' => 'sa.konten@example.com',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
        ]);

        // Key liar di luar whitelist ditolak 404
        $this->actingAs($operator)->put('/admin/profil-setting/key_liar_tidak_valid', [
            'judul' => 'Test Liar',
            'konten' => 'Isi liar',
        ])->assertStatus(404);

        // Rich text Quill disanitasi (script dihapus, tag tebal dipertahankan)
        $this->actingAs($operator)->put('/admin/profil-setting/profil_ppid', [
            'judul' => 'Profil PPID Resmi',
            'konten' => '<p><strong>Komitmen Transparansi</strong></p><script>alert(1)</script>',
        ])->assertRedirect();

        $profil = ProfilSetting::where('key', 'profil_ppid')->first();
        $this->assertStringContainsString('<strong>Komitmen Transparansi</strong>', $profil->konten);
        $this->assertStringNotContainsString('<script>', $profil->konten);

        // Buat berita uji, operator ditolak (403) saat hapus, superadmin diizinkan
        $berita = \App\Models\Berita::create([
            'judul' => 'Berita Uji Hapus',
            'slug' => 'berita-uji-hapus',
            'kategori' => 'Informasi',
            'konten' => 'Konten berita uji',
            'tanggal_publish' => now(),
            'status' => 'published',
        ]);

        $this->actingAs($operator)->delete("/admin/berita/{$berita->id}")->assertStatus(403);
        $this->assertDatabaseHas('beritas', ['id' => $berita->id]);

        $this->actingAs($superadmin)->delete("/admin/berita/{$berita->id}")->assertRedirect();
        $this->assertDatabaseMissing('beritas', ['id' => $berita->id]);
    }

    public function test_penguncian_akun_petugas_setelah_5x_gagal_login(): void
    {
        \Illuminate\Support\Facades\RateLimiter::clear('login-lockout:petugas.lock@example.com');

        User::create([
            'name' => 'Petugas Lockout',
            'email' => 'petugas.lock@example.com',
            'password' => Hash::make('PasswordBenar123'),
            'role' => 'operator',
        ]);

        // 5 kali percobaan gagal
        for ($i = 1; $i <= 5; $i++) {
            $res = $this->post('/login', [
                'email' => 'petugas.lock@example.com',
                'password' => 'PasswordSalah',
            ]);
            $res->assertSessionHasErrors('email');
        }

        // Percobaan ke-6 meskipun password BENAR tetap ditolak karena akun terkunci sementara
        $lockedRes = $this->post('/login', [
            'email' => 'petugas.lock@example.com',
            'password' => 'PasswordBenar123',
        ]);
        $lockedRes->assertSessionHasErrors('email');
        $this->assertGuest();

        \Illuminate\Support\Facades\RateLimiter::clear('login-lockout:petugas.lock@example.com');
    }
}
