<div 
    x-data="deleteMahasiswaGlobalModal()"
    @confirm-delete-mahasiswa.window="openConfirm($event.detail)"
    class="relative z-50"
>
    <!-- 1. MODAL KONFIRMASI HAPUS MAHASISWA -->
    <div 
        x-show="confirmOpen" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4"
        style="display: none;"
    >
        <div 
            class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-100 transform transition-all"
            @click.away="closeConfirm()"
            @keydown.escape.window="closeConfirm()"
        >
            <!-- Danger Icon Header -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm tracking-tight leading-snug">Hapus Data Mahasiswa</h3>
                        <span class="text-[10px] text-rose-500 font-bold uppercase tracking-wider">Aksi Permanen Database</span>
                    </div>
                </div>
                <button 
                    type="button" 
                    @click="closeConfirm()" 
                    class="text-slate-400 hover:text-slate-600 rounded-lg p-1.5 hover:bg-slate-50 transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Student Card info -->
            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/60 mb-4">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Target Mahasiswa yang Dihapus:</div>
                <div class="text-sm font-extrabold text-slate-800 leading-snug" x-text="alumniName"></div>
                <div class="flex flex-wrap items-center gap-2 mt-1.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-white border border-slate-200 text-slate-700">
                        NIM: <span x-text="alumniNim" class="ml-1"></span>
                    </span>
                    <span class="text-[11px] font-medium text-slate-500" x-text="alumniProdi"></span>
                </div>
            </div>

            <!-- Caution Notice -->
            <div class="p-3.5 bg-rose-50/60 border border-rose-100 rounded-2xl text-xs text-rose-800 mb-6 flex items-start gap-2.5">
                <svg class="w-4 h-4 text-rose-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div class="text-[11px] leading-relaxed">
                    Data mahasiswa, seluruh file fisik (Pas Foto, Berkas Persyaratan, Dokumen Wisuda), dan riwayat ijazah akan <strong>dihapus secara permanen dari database</strong> dan tidak dapat dikembalikan.
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button 
                    type="button" 
                    @click="closeConfirm()" 
                    class="px-4 py-2.5 border border-slate-200 text-xs font-bold text-slate-600 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button 
                    type="button" 
                    @click="executeDelete()" 
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md shadow-rose-600/20 hover:shadow-lg transition-all cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Ya, Hapus Mahasiswa
                </button>
            </div>
        </div>
    </div>

    <!-- 2. FULLSCREEN LOADING SCREEN & DATABASE SUDAH TERHAPUS SCREEN -->
    <div 
        x-show="loadingOpen" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4"
        style="display: none;"
    >
        <div class="relative bg-white border border-slate-100 shadow-2xl rounded-3xl p-7 max-w-sm w-full text-center overflow-hidden">
            
            <!-- STATE 1: SEDANG MENGHAPUS (Deleting from Database) -->
            <template x-if="state === 'deleting'">
                <div>
                    <!-- Rotating & Pulsing Spinner with Trash Icon -->
                    <div class="relative w-20 h-20 mx-auto mb-5 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full border-4 border-slate-100"></div>
                        <div class="absolute inset-0 rounded-full border-4 border-rose-500 border-t-transparent animate-spin"></div>
                        <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 shadow-sm animate-pulse">
                            <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                    </div>

                    <!-- Status Pill -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                        Sedang Menghapus Database
                    </span>

                    <!-- Heading -->
                    <h3 class="text-base font-extrabold text-slate-800 mt-3.5 tracking-tight">Menghapus Data Mahasiswa</h3>
                    
                    <!-- Subtitle -->
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Sistem sedang membersihkan berkas digital dan menghapus entri <span class="text-slate-700 font-bold" x-text="alumniName"></span> dari database.
                    </p>

                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-100 rounded-full h-2 mt-5 overflow-hidden border border-slate-200/60">
                        <div 
                            class="h-2 rounded-full transition-all duration-200 ease-out" 
                            style="background: linear-gradient(90deg, #f43f5e 0%, #e11d48 100%);"
                            :style="'width: ' + progressPercent + '%'"
                        ></div>
                    </div>
                    <span class="text-[10px] font-mono font-bold text-slate-400 mt-2 block" x-text="'Proses: ' + progressPercent + '%'"></span>
                </div>
            </template>

            <!-- STATE 2: DATABASE SUDAH TERHAPUS (Success Transition) -->
            <template x-if="state === 'deleted'">
                <div>
                    <!-- Bouncing Success Checkmark -->
                    <div class="relative w-20 h-20 mx-auto mb-5 flex items-center justify-center">
                        <div class="w-20 h-20 rounded-full bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center text-emerald-600 shadow-lg shadow-emerald-500/10 animate-bounce">
                            <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>

                    <!-- Status Pill -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Database Terhapus
                    </span>

                    <!-- Heading -->
                    <h3 class="text-base font-extrabold text-slate-800 mt-3.5 tracking-tight">Data Berhasil Dihapus!</h3>
                    
                    <!-- Subtitle -->
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Data mahasiswa <strong class="text-rose-600 font-bold" x-text="alumniName"></strong> (NIM: <span class="font-mono text-slate-700" x-text="alumniNim"></span>) beserta seluruh berkas telah sukses dihapus dari database.
                    </p>

                    <!-- Redirect indicator -->
                    <div class="mt-6 flex items-center justify-center gap-2 text-[11px] text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 py-2.5 px-3 rounded-xl">
                        <svg class="w-3.5 h-3.5 text-emerald-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Memperbarui tampilan &amp; mengalihkan...</span>
                    </div>
                </div>
            </template>

            <!-- STATE 3: ERROR STATE -->
            <template x-if="state === 'error'">
                <div>
                    <!-- Error Icon -->
                    <div class="relative w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-rose-50 border-2 border-rose-200 flex items-center justify-center text-rose-600 shadow-sm">
                            <svg class="w-8 h-8 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>

                    <!-- Status Pill -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wider">
                        Gagal Menghapus
                    </span>

                    <!-- Heading -->
                    <h3 class="text-base font-bold text-slate-800 mt-3">Terjadi Kesalahan</h3>
                    
                    <!-- Subtitle -->
                    <div class="mt-2.5 p-3 rounded-xl bg-rose-50/70 border border-rose-100 text-left">
                        <p class="text-xs text-rose-700 leading-relaxed font-medium" x-text="errorMessage"></p>
                    </div>

                    <!-- Close button -->
                    <div class="mt-6">
                        <button 
                            type="button" 
                            @click="closeAll()" 
                            class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-sm transition-colors cursor-pointer"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function deleteMahasiswaGlobalModal() {
    return {
        confirmOpen: false,
        loadingOpen: false,
        state: 'deleting', // 'deleting' | 'deleted' | 'error'
        alumniId: null,
        alumniName: '',
        alumniNim: '',
        alumniProdi: '',
        deleteUrl: '',
        errorMessage: '',
        redirectUrl: '{{ route('admin.alumni.index') }}',
        progressPercent: 0,
        progressInterval: null,

        openConfirm(detail) {
            this.alumniId = detail.id;
            this.alumniName = detail.nama || '';
            this.alumniNim = detail.nim || '';
            this.alumniProdi = detail.prodi || '';
            this.deleteUrl = detail.url || ('/admin/alumni/' + detail.id);
            this.confirmOpen = true;
            this.loadingOpen = false;
            this.state = 'deleting';
            this.progressPercent = 0;
        },

        closeConfirm() {
            this.confirmOpen = false;
        },

        closeAll() {
            this.confirmOpen = false;
            this.loadingOpen = false;
            this.state = 'deleting';
            if (this.progressInterval) {
                clearInterval(this.progressInterval);
                this.progressInterval = null;
            }
        },

        async executeDelete() {
            this.confirmOpen = false;
            this.loadingOpen = true;
            this.state = 'deleting';
            this.progressPercent = 20;

            // Animate progress smoothly while deleting
            this.progressInterval = setInterval(() => {
                if (this.state === 'deleting' && this.progressPercent < 88) {
                    this.progressPercent += Math.floor(Math.random() * 12) + 5;
                }
            }, 180);

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const startTime = Date.now();
                const response = await fetch(this.deleteUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-HTTP-Method-Override': 'DELETE',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        _method: 'DELETE',
                        _token: csrfToken
                    })
                });

                const rawText = await response.text();
                let data = null;
                try {
                    data = JSON.parse(rawText);
                } catch (parseErr) {
                    console.error('Server non-JSON response:', rawText);
                    if (response.status === 405 || response.status === 404) {
                        throw new Error('Route penghapusan belum terdaftar di cPanel (Error ' + response.status + '). Pastikan file routes/web.php di cPanel sudah diperbarui.');
                    } else if (response.status === 419) {
                        throw new Error('Sesi halaman telah kedaluwarsa (Error 419). Silakan refresh halaman dan coba kembali.');
                    } else {
                        throw new Error('Server mengembalikan respon error (' + response.status + ').');
                    }
                }
                
                // Keep the deleting state visible for at least 700ms for smooth visual rhythm
                const elapsed = Date.now() - startTime;
                if (elapsed < 700) {
                    await new Promise(r => setTimeout(r, 700 - elapsed));
                }

                if (this.progressInterval) {
                    clearInterval(this.progressInterval);
                    this.progressInterval = null;
                }

                if (response.ok && data && data.success) {
                    // Transition to 'deleted' state (Database Sudah Terhapus)
                    this.progressPercent = 100;
                    this.state = 'deleted';
                    this.redirectUrl = data.redirect || '{{ route('admin.alumni.index') }}';

                    // Give admin 1.6s to view the 'Database Sudah Terhapus' screen before redirecting
                    setTimeout(() => {
                        window.location.href = this.redirectUrl;
                    }, 1600);
                } else {
                    this.state = 'error';
                    this.errorMessage = (data && data.message) ? data.message : 'Gagal menghapus data dari database (Status ' + response.status + ').';
                }
            } catch (err) {
                if (this.progressInterval) {
                    clearInterval(this.progressInterval);
                    this.progressInterval = null;
                }
                this.state = 'error';
                this.errorMessage = err.message || 'Terjadi kesalahan jaringan atau server saat menghapus data mahasiswa.';
            }
        }
    };
}
</script>
