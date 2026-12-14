<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumniRequest;
use App\Http\Requests\UpdateAlumniRequest;
use App\Models\Alumni;
use App\Models\Dokumen;
use App\Models\Ijazah;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlumniController extends Controller
{
    /**
     * Show the public alumni registration form.
     */
    public function showRegister()
    {
        return view('public.register');
    }

    /**
     * Store a newly created alumni in storage (and related document/ijazah records).
     */
    public function register(StoreAlumniRequest $request)
    {
        try {
            DB::beginTransaction();

            // Store pas foto to public disk
            $pasFotoPath = $request->file('pas_foto')->store('pas_foto', 'public');
            // Store berkas persyaratan PDF to public disk
            $berkasPersyaratanPath = $request->file('berkas_persyaratan')->store('berkas_persyaratan', 'public');

            // Create Alumnus
            $alumni = Alumni::create([
                'nama' => $request->nama,
                'nim' => $request->nim,
                'nik' => $request->nik,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'program_studi' => $request->program_studi,
                'jurusan' => $request->jurusan,
                'tahun_masuk' => $request->tahun_masuk,
                'tahun_lulus' => $request->tahun_lulus,
                'email' => $request->email,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'status_verifikasi' => 'Belum Diverifikasi',
            ]);

            // Create Dokumen relation with pas foto path & berkas persyaratan PDF path
            Dokumen::create([
                'alumni_id' => $alumni->id,
                'pas_foto' => $pasFotoPath,
                'pas_foto_status' => 'Menunggu Verifikasi',
                'berkas_persyaratan' => $berkasPersyaratanPath,
                'berkas_persyaratan_status' => 'Menunggu Verifikasi',
            ]);

            // Create Ijazah relation
            Ijazah::create([
                'alumni_id' => $alumni->id,
                'status' => 'Belum Diambil',
            ]);

            // Create Pengembalian record for 6 Graduation Document Checklist (Bagian B)
            Pengembalian::create([
                'alumni_id' => $alumni->id,
                'foto_ijazah_status' => 'Belum Siap',
                'bukti_transkrip_status' => 'Belum Siap',
                'sertifikat_profesi_status' => 'Belum Siap',
                'skpi_status' => 'Belum Siap',
                'kartu_ikapode_status' => 'Belum Siap',
                'foto_wisuda_status' => 'Belum Siap',
            ]);

            DB::commit();

            return redirect()->route('public.register.sukses', $alumni->id)
                ->with('toast_success', 'Data alumni dan berkas persyaratan berhasil dikirim!');

        } catch (\Exception $e) {
            DB::rollBack();

            // Cleanup uploaded files on failure
            if (isset($pasFotoPath)) Storage::disk('public')->delete($pasFotoPath);
            if (isset($berkasPersyaratanPath)) Storage::disk('public')->delete($berkasPersyaratanPath);

            return back()->withInput()->with('toast_error', 'Gagal mendaftar: ' . $e->getMessage());
        }
    }

    /**
     * Show registration success screen.
     */
    public function showSuccess($id)
    {
        $alumni = Alumni::with('dokumen', 'ijazah')->findOrFail($id);
        return view('public.success', compact('alumni'));
    }

    /**
     * Admin: List all alumni with sorting, search, filter, and pagination.
     */
    public function adminIndex(Request $request)
    {
        $query = Alumni::with('dokumen', 'ijazah');

        // Search realtime (sanitized against wildcard manipulation)
        if ($request->filled('search')) {
            $search = addcslashes(trim($request->search), '%_\\');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('nomor_registrasi', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter Program Studi
        if ($request->filled('program_studi')) {
            $query->where('program_studi', $request->program_studi);
        }

        // Filter Status Verifikasi
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        $allowedSorts = ['nama', 'nim', 'program_studi', 'email', 'created_at', 'status_verifikasi'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $alumniList = $query->paginate(10)->withQueryString();

        // Get unique program studi for filtering options
        $programStudis = Alumni::select('program_studi')->distinct()->pluck('program_studi')->toArray();

        return view('admin.alumni.index', compact('alumniList', 'programStudis'));
    }

    /**
     * Admin: Show detail of alumnus with PDF view support.
     */
    public function adminShow(Alumni $alumni)
    {
        $alumni->load('dokumen', 'ijazah', 'pengembalian');
        $berkasConfig = Dokumen::getBerkasConfig();
        $documentConfig = Pengembalian::getDocumentItemsConfig();

        return view('admin.alumni.show', compact('alumni', 'berkasConfig', 'documentConfig'));
    }

    /**
     * Admin: Verify Alumnus.
     */
    public function adminVerify(UpdateAlumniRequest $request, Alumni $alumni)
    {
        $alumni->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_admin' => $request->catatan_admin,
        ]);

        // If approving alumni, mark all 6 documents in Dokumen as Diverifikasi
        if ($request->status_verifikasi === 'Sudah Diverifikasi' && $alumni->dokumen) {
            $berkasConfig = Dokumen::getBerkasConfig();
            $dokUpdates = [];
            foreach ($berkasConfig as $item) {
                $dokUpdates[$item['status_field']] = 'Diverifikasi';
                $dokUpdates[$item['catatan_field']] = null;
            }
            $alumni->dokumen->update($dokUpdates);
        }

        return back()->with('toast_success', 'Status verifikasi ' . $alumni->nama . ' berhasil diperbarui (' . $request->status_verifikasi . ').');
    }

    /**
     * Admin: Show dedicated student deletion page with search, filter, and confirmation loading screen.
     */
    public function adminHapus(Request $request)
    {
        $query = Alumni::query()->with('dokumen');

        if ($request->filled('search')) {
            $search = addcslashes(trim($request->search), '%_\\');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('nomor_registrasi', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('program_studi')) {
            $query->where('program_studi', $request->program_studi);
        }

        $alumniList = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        $programStudis = Alumni::select('program_studi')->distinct()->whereNotNull('program_studi')->pluck('program_studi')->toArray();

        return view('admin.alumni.hapus', compact('alumniList', 'programStudis'));
    }

    /**
     * Admin: Delete Alumnus and associated data & physical files.
     */
    public function destroy(Request $request, $alumni)
    {
        try {
            DB::beginTransaction();

            $alumniModel = ($alumni instanceof Alumni) ? $alumni : Alumni::findOrFail($alumni);
            $nama = $alumniModel->nama;
            $nim = $alumniModel->nim;

            // Delete physical files from Dokumen safely
            if ($alumniModel->dokumen) {
                $dokumen = $alumniModel->dokumen;
                $fileFields = [
                    'pas_foto', 'berkas_persyaratan', 'surat_bebas_pustaka',
                    'keabsahan_data', 'pengembalian_toga', 'bank_ijazah',
                    'tracer_study'
                ];
                foreach ($fileFields as $field) {
                    try {
                        if (!empty($dokumen->$field) && Storage::disk('public')->exists($dokumen->$field)) {
                            Storage::disk('public')->delete($dokumen->$field);
                        }
                    } catch (\Throwable $fileEx) {
                        // Keep going even if a specific physical file cannot be removed
                    }
                }
                $dokumen->delete();
            }

            // Delete physical files from Pengembalian safely
            if ($alumniModel->pengembalian) {
                $pengembalian = $alumniModel->pengembalian;
                $pengembalianFiles = [
                    'pengambilan_ijazah_file', 'pengembalian_toga_file', 'bank_ijazah_file',
                    'foto_ijazah_file', 'bukti_transkrip_file', 'sertifikat_profesi_file',
                    'skpi_file', 'foto_wisuda_file', 'kartu_ikapode_file'
                ];
                foreach ($pengembalianFiles as $field) {
                    try {
                        if (!empty($pengembalian->$field) && Storage::disk('public')->exists($pengembalian->$field)) {
                            Storage::disk('public')->delete($pengembalian->$field);
                        }
                    } catch (\Throwable $fileEx) {
                        // Keep going
                    }
                }
                $pengembalian->delete();
            }

            // Delete Ijazah record if exists
            if ($alumniModel->ijazah) {
                $alumniModel->ijazah->delete();
            }

            // Finally, delete the Alumnus
            $alumniModel->delete();

            DB::commit();

            $redirectUrl = str_contains($request->headers->get('referer', ''), 'hapus-mahasiswa')
                ? route('admin.alumni.hapus')
                : route('admin.alumni.index');

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Data mahasiswa {$nama} ({$nim}) berhasil dihapus dari database.",
                    'redirect' => $redirectUrl
                ]);
            }

            return redirect()->to($redirectUrl)
                ->with('toast_success', "Data mahasiswa {$nama} ({$nim}) berhasil dihapus dari database.");

        } catch (\Throwable $e) {
            DB::rollBack();

            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                // Return 200 with success=false so Cloudflare / WAF never intercepts and crashes with 520
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus data mahasiswa: ' . $e->getMessage()
                ], 200);
            }

            return back()->with('toast_error', 'Gagal menghapus data mahasiswa: ' . $e->getMessage());
        }
    }
}
