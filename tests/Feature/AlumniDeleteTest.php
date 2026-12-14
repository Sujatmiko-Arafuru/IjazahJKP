<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Alumni;
use App\Models\Dokumen;
use App\Models\Ijazah;
use App\Models\Pengembalian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlumniDeleteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated guest cannot delete an alumnus.
     */
    public function test_guest_cannot_delete_alumni()
    {
        $alumni = Alumni::create([
            'nomor_registrasi' => 'ALM-2026-000001',
            'nama' => 'Mahasiswa Test Guest',
            'nim' => 'P07133020001',
            'nik' => '5171012345678901',
            'tempat_lahir' => 'Denpasar',
            'tanggal_lahir' => '2001-05-12',
            'jenis_kelamin' => 'Laki-laki',
            'program_studi' => 'D3 Keperawatan',
            'jurusan' => 'Keperawatan',
            'tahun_masuk' => 2020,
            'tahun_lulus' => 2023,
            'email' => 'guest_test@test.com',
            'no_hp' => '081234567890',
            'alamat' => 'Denpasar',
            'status_verifikasi' => 'Belum Diverifikasi',
        ]);

        $response = $this->delete(route('admin.alumni.destroy', $alumni->id));
        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('alumni', [
            'id' => $alumni->id,
        ]);
    }

    /**
     * Admin can delete alumnus, related documents, ijazah, pengembalian, and physical storage files.
     */
    public function test_admin_can_delete_alumni_and_cleanup_files()
    {
        Storage::fake('public');

        $admin = Admin::create([
            'name' => 'Admin D3 JKP',
            'username' => 'AdminD3JKP',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
        ]);

        // Upload dummy files
        $pasFoto = UploadedFile::fake()->image('pasfoto.jpg')->store('pas_foto', 'public');
        $berkasPdf = UploadedFile::fake()->create('berkas.pdf', 500, 'application/pdf')->store('berkas_persyaratan', 'public');
        $togaFoto = UploadedFile::fake()->image('toga.jpg')->store('pengembalian', 'public');

        // Confirm files exist in fake storage
        Storage::disk('public')->assertExists($pasFoto);
        Storage::disk('public')->assertExists($berkasPdf);
        Storage::disk('public')->assertExists($togaFoto);

        $alumni = Alumni::create([
            'nomor_registrasi' => 'ALM-2026-000002',
            'nama' => 'I Made Mahasiswa Dihapus',
            'nim' => 'P07133020002',
            'nik' => '5171012345678902',
            'tempat_lahir' => 'Denpasar',
            'tanggal_lahir' => '2001-08-20',
            'jenis_kelamin' => 'Laki-laki',
            'program_studi' => 'D3 Keperawatan',
            'jurusan' => 'Keperawatan',
            'tahun_masuk' => 2020,
            'tahun_lulus' => 2023,
            'email' => 'dihapus@test.com',
            'no_hp' => '081234567891',
            'alamat' => 'Denpasar',
            'status_verifikasi' => 'Belum Diverifikasi',
        ]);

        $dokumen = Dokumen::create([
            'alumni_id' => $alumni->id,
            'pas_foto' => $pasFoto,
            'pas_foto_status' => 'Menunggu Verifikasi',
            'berkas_persyaratan' => $berkasPdf,
            'berkas_persyaratan_status' => 'Menunggu Verifikasi',
        ]);

        $ijazah = Ijazah::create([
            'alumni_id' => $alumni->id,
            'status' => 'Belum Diambil',
        ]);

        $pengembalian = Pengembalian::create([
            'alumni_id' => $alumni->id,
            'pengembalian_toga_file' => $togaFoto,
            'pengembalian_toga_status' => 'Menunggu Verifikasi',
        ]);

        // Delete request by authenticated admin
        $response = $this->actingAs($admin)
            ->delete(route('admin.alumni.destroy', $alumni->id));

        $response->assertRedirect(route('admin.alumni.index'));
        $response->assertSessionHas('toast_success');

        // Assert database records removed
        $this->assertDatabaseMissing('alumni', ['id' => $alumni->id]);
        $this->assertDatabaseMissing('dokumen', ['id' => $dokumen->id]);
        $this->assertDatabaseMissing('ijazah', ['id' => $ijazah->id]);
        $this->assertDatabaseMissing('pengembalian', ['id' => $pengembalian->id]);

        // Assert physical files deleted from storage
        Storage::disk('public')->assertMissing($pasFoto);
        Storage::disk('public')->assertMissing($berkasPdf);
        Storage::disk('public')->assertMissing($togaFoto);
    }

    /**
     * Admin can delete alumnus via JSON / AJAX and receives JSON response.
     */
    public function test_admin_can_delete_alumni_via_json()
    {
        $admin = Admin::create([
            'name' => 'Admin D3 JKP',
            'username' => 'AdminD3JKP',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
        ]);

        $alumni = Alumni::create([
            'nomor_registrasi' => 'ALM-2026-000003',
            'nama' => 'Ni Wayan Mahasiswa AJAX',
            'nim' => 'P07133020003',
            'nik' => '5171012345678903',
            'tempat_lahir' => 'Denpasar',
            'tanggal_lahir' => '2001-09-15',
            'jenis_kelamin' => 'Perempuan',
            'program_studi' => 'D3 Keperawatan',
            'jurusan' => 'Keperawatan',
            'tahun_masuk' => 2020,
            'tahun_lulus' => 2023,
            'email' => 'ajax@test.com',
            'no_hp' => '081234567892',
            'alamat' => 'Denpasar',
            'status_verifikasi' => 'Belum Diverifikasi',
        ]);

        $response = $this->actingAs($admin)
            ->deleteJson(route('admin.alumni.destroy', $alumni->id));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'redirect',
        ]);

        $this->assertDatabaseMissing('alumni', ['id' => $alumni->id]);
    }

    /**
     * Admin can delete alumnus via POST JSON and receives JSON response.
     */
    public function test_admin_can_delete_alumni_via_post_json()
    {
        $admin = Admin::create([
            'name' => 'Admin D3 JKP',
            'username' => 'AdminD3JKP',
            'email' => 'admin_post@test.com',
            'password' => bcrypt('password123'),
        ]);

        $alumni = Alumni::create([
            'nomor_registrasi' => 'ALM-2026-000005',
            'nama' => 'Mahasiswa Test POST',
            'nim' => 'P07133020005',
            'nik' => '5171012345678905',
            'tempat_lahir' => 'Denpasar',
            'tanggal_lahir' => '2001-09-15',
            'jenis_kelamin' => 'Laki-laki',
            'program_studi' => 'D3 Keperawatan',
            'jurusan' => 'Keperawatan',
            'tahun_masuk' => 2020,
            'tahun_lulus' => 2023,
            'email' => 'post_test@test.com',
            'no_hp' => '081234567895',
            'alamat' => 'Denpasar',
            'status_verifikasi' => 'Belum Diverifikasi',
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.alumni.destroy', $alumni->id));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseMissing('alumni', ['id' => $alumni->id]);
    }

    /**
     * Admin can view hapus mahasiswa page and view contains no syntax bleeding.
     */
    public function test_admin_can_access_hapus_mahasiswa_page()
    {
        $admin = Admin::create([
            'name' => 'Admin D3 JKP',
            'username' => 'AdminD3JKP',
            'email' => 'admin_page@test.com',
            'password' => bcrypt('password123'),
        ]);

        $alumni = Alumni::create([
            'nomor_registrasi' => 'ALM-2026-000004',
            'nama' => 'Ni Kadek Mahasiswa View',
            'nim' => 'P07133020004',
            'nik' => '5171012345678904',
            'tempat_lahir' => 'Denpasar',
            'tanggal_lahir' => '2001-09-15',
            'jenis_kelamin' => 'Perempuan',
            'program_studi' => 'D3 Keperawatan',
            'jurusan' => 'Keperawatan',
            'tahun_masuk' => 2020,
            'tahun_lulus' => 2023,
            'email' => 'kadek@test.com',
            'no_hp' => '081234567894',
            'alamat' => 'Denpasar',
            'status_verifikasi' => 'Belum Diverifikasi',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.alumni.hapus'));

        $response->assertStatus(200);
        $response->assertSee('Hapus Mahasiswa dari Database');
        $response->assertSee('Ni Kadek Mahasiswa View');
        $response->assertSee('P07133020004');
        $response->assertSee('hapusMahasiswaManager');
        $response->assertDontSee('} } }">');
    }
}


