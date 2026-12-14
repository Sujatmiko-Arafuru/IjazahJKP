@extends('layouts.admin')

@section('title', 'Hapus Mahasiswa')
@section('page_title', 'Hapus Mahasiswa dari Database')

@section('admin_content')
<div x-data="hapusMahasiswaManager()">


    <!-- Top Banner Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-xs border border-slate-100 mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-64 h-64 bg-rose-50/60 rounded-full blur-3xl pointer-events-none -mr-16 -mt-16"></div>
        <div class="flex items-start gap-4 relative z-10 max-w-2xl">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 flex-shrink-0 shadow-xs mt-0.5">
                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    Modul Manajemen Data Mahasiswa
                </span>
                <h2 class="text-base sm:text-lg font-black text-slate-800 tracking-tight leading-snug">
                    Kelola &amp; Hapus Data Mahasiswa dari Database
                </h2>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Hapus entri mahasiswa yang salah mendaftar atau tidak valid. Sistem akan menghapus data pendaftaran, biodata, serta membersihkan file fisik berkas persyaratan (PDF &amp; pas foto) dari penyimpanan server.
                </p>
            </div>
        </div>
    </div>

    <!-- Filter & Search Controls Card -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-xs mb-6">
        <form method="GET" action="{{ route('admin.alumni.hapus') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <!-- Search bar -->
            <div class="sm:col-span-6 lg:col-span-5">
                <label for="search" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pencarian Mahasiswa</label>
                <div class="relative">
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500/20 pl-9" 
                           placeholder="Cari Nama, NIM, No. Registrasi...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Prodi Filter -->
            <div class="sm:col-span-4 lg:col-span-4">
                <label for="program_studi" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Program Studi</label>
                <select name="program_studi" id="program_studi" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500/20">
                    <option value="">-- Semua Program Studi --</option>
                    @foreach ($programStudis as $p)
                        <option value="{{ $p }}" {{ request('program_studi') === $p ? 'selected' : '' }}>
                            {{ $p }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="sm:col-span-2 lg:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-all shadow-xs cursor-pointer">
                    Cari
                </button>
                @if(request()->hasAny(['search', 'program_studi']))
                    <a href="{{ route('admin.alumni.hapus') }}" class="inline-flex items-center justify-center px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-all" title="Reset Filter">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Student Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($alumniList as $alm)
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-xs hover:shadow-md transition-all flex flex-col justify-between" id="card-alumni-{{ $alm->id }}">
                <div>
                    <!-- Header card -->
                    <div class="flex items-start gap-3.5 pb-4 border-b border-slate-100 mb-4">
                        @if ($alm->dokumen && $alm->dokumen->pas_foto)
                            <img src="{{ route('admin.dokumen.view', [$alm->id, 'pas_foto']) }}" 
                                 class="w-12 h-14 object-cover rounded-xl border border-slate-200 shadow-xs flex-shrink-0"
                                 alt="Foto">
                        @else
                            <div class="w-12 h-14 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-[9px] font-bold text-slate-400 flex-shrink-0">
                                No Foto
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <h3 class="text-xs font-bold text-slate-800 leading-snug truncate" title="{{ $alm->nama }}">
                                {{ $alm->nama }}
                            </h3>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-slate-100 border border-slate-200 text-slate-700">
                                    {{ $alm->nim }}
                                </span>
                            </div>
                            <span class="text-[10px] text-slate-400 font-semibold block mt-1 truncate" title="{{ $alm->program_studi }}">
                                {{ $alm->program_studi }}
                            </span>
                        </div>
                    </div>

                    <!-- Meta details -->
                    <div class="space-y-1.5 text-[11px] text-slate-500 mb-4">
                        <div class="flex justify-between">
                            <span class="text-slate-400">No. Reg:</span>
                            <span class="font-mono font-bold text-primary">{{ $alm->nomor_registrasi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Status Verifikasi:</span>
                            <x-badge type="{{ $alm->status_verifikasi }}">
                                {{ $alm->status_verifikasi }}
                            </x-badge>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Email:</span>
                            <span class="truncate max-w-[150px] text-slate-700 font-medium">{{ $alm->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Tgl Daftar:</span>
                            <span>{{ $alm->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Button: Hapus Mahasiswa -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
                    <button 
                        type="button"
                        @click="askDelete({{ $alm->id }}, '{{ addslashes($alm->nama) }}', '{{ $alm->nim }}', '{{ addslashes($alm->program_studi) }}')"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200/80 rounded-xl transition-all shadow-xs cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus Mahasiswa
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl border border-slate-100 p-12 text-center">
                <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-700">Tidak ada data mahasiswa ditemukan</h3>
                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    <div class="mt-8">
        <x-pagination :paginator="$alumniList" />
    </div>

    <!-- ======================================================== -->
    <!-- 1. MODAL KONFIRMASI HAPUS MAHASISWA                      -->
    <!-- ======================================================== -->
    <div 
        x-cloak
        x-show="confirmModalOpen" 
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
            @click.away="confirmModalOpen = false"
            @keydown.escape.window="confirmModalOpen = false"
        >
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm tracking-tight leading-snug">Hapus Data Mahasiswa</h3>
                        <span class="text-[10px] text-rose-500 font-bold uppercase tracking-wider">Aksi Permanen Database</span>
                    </div>
                </div>
                <button type="button" @click="confirmModalOpen = false" class="text-slate-400 hover:text-slate-600 rounded-lg p-1.5 hover:bg-slate-50 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Student Card info -->
            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/60 mb-4">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Target Mahasiswa yang Dihapus:</div>
                <div class="text-sm font-extrabold text-slate-800 leading-snug" x-text="targetName"></div>
                <div class="flex flex-wrap items-center gap-2 mt-1.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-white border border-slate-200 text-slate-700">
                        NIM: <span x-text="targetNim" class="ml-1"></span>
                    </span>
                    <span class="text-[11px] font-medium text-slate-500" x-text="targetProdi"></span>
                </div>
            </div>

            <!-- Caution Notice -->
            <div class="p-3.5 bg-rose-50/60 border border-rose-100 rounded-2xl text-xs text-rose-800 mb-6 flex items-start gap-2.5">
                <svg class="w-4 h-4 text-rose-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                <div class="text-[11px] leading-relaxed">
                    Data pendaftaran, seluruh berkas digital (Pas Foto &amp; PDF Berkas Persyaratan), dan riwayat ijazah akan <strong>dihapus permanen dari database</strong> dan tidak dapat dikembalikan.
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button type="button" @click="confirmModalOpen = false" class="px-4 py-2.5 border border-slate-200 text-xs font-bold text-slate-600 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="button" @click="executeDeletion()" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-md shadow-rose-600/20 hover:shadow-lg transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    Ya, Hapus Sekarang
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 2. FULLSCREEN LOADING SCREEN (PROSES HAPUS DATABASE)    -->
    <!-- ======================================================== -->
    <div 
        x-cloak
        x-show="loadingScreenOpen" 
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
            <template x-if="statusState === 'deleting'">
                <div>
                    <!-- Rotating & Pulsing Spinner with Trash Icon -->
                    <div class="relative w-20 h-20 mx-auto mb-5 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full border-4 border-slate-100"></div>
                        <div class="absolute inset-0 rounded-full border-4 border-rose-500 border-t-transparent animate-spin"></div>
                        <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 shadow-sm animate-pulse">
                            <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </div>
                    </div>

                    <!-- Status Pill -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                        Sedang Menghapus Database
                    </span>

                    <!-- Heading -->
                    <h3 class="text-base font-extrabold text-slate-800 mt-3.5 tracking-tight">Menghapus Data Mahasiswa</h3>
                    
                    <!-- Subtitle & Stage message -->
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed" x-text="stageMessage"></p>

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

            <!-- STATE 2: DATABASE SUDAH TERHAPUS (Success State) -->
            <template x-if="statusState === 'deleted'">
                <div>
                    <!-- Bouncing Success Checkmark -->
                    <div class="relative w-20 h-20 mx-auto mb-5 flex items-center justify-center">
                        <div class="w-20 h-20 rounded-full bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center text-emerald-600 shadow-lg shadow-emerald-500/10 animate-bounce">
                            <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                        </div>
                    </div>

                    <!-- Status Pill -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Database Terhapus
                    </span>

                    <!-- Heading -->
                    <h3 class="text-base font-extrabold text-slate-800 mt-3.5 tracking-tight">Data Berhasil Dihapus!</h3>
                    
                    <!-- Subtitle -->
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Data mahasiswa <strong class="text-rose-600 font-bold" x-text="targetName"></strong> (NIM: <span class="font-mono text-slate-700" x-text="targetNim"></span>) beserta seluruh berkas telah sukses dihapus dari database.
                    </p>

                    <!-- Auto close note -->
                    <div class="mt-6 flex items-center justify-center gap-2 text-[11px] text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 py-2.5 px-3 rounded-xl">
                        <svg class="w-3.5 h-3.5 text-emerald-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span>Menyegarkan data database...</span>
                    </div>
                </div>
            </template>

            <!-- STATE 3: ERROR STATE -->
            <template x-if="statusState === 'error'">
                <div>
                    <!-- Error Icon -->
                    <div class="relative w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-rose-50 border-2 border-rose-200 flex items-center justify-center text-rose-600 shadow-sm">
                            <svg class="w-8 h-8 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wider">
                        Gagal Menghapus
                    </span>

                    <h3 class="text-base font-bold text-slate-800 mt-3">Terjadi Kesalahan</h3>
                    <div class="mt-2.5 p-3 rounded-xl bg-rose-50/70 border border-rose-100 text-left">
                        <p class="text-xs text-rose-700 leading-relaxed font-medium" x-text="errorMessage"></p>
                    </div>

                    <div class="mt-6">
                        <button type="button" @click="loadingScreenOpen = false" class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-sm transition-colors cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function hapusMahasiswaManager() {
    return {
        confirmModalOpen: false,
        loadingScreenOpen: false,
        statusState: 'deleting', // 'deleting' | 'deleted' | 'error'
        targetId: null,
        targetName: '',
        targetNim: '',
        targetProdi: '',
        progressPercent: 0,
        stageMessage: 'Menghubungkan ke database...',
        errorMessage: '',
        intervalId: null,

        askDelete(id, name, nim, prodi) {
            this.targetId = id;
            this.targetName = name;
            this.targetNim = nim;
            this.targetProdi = prodi;
            this.confirmModalOpen = true;
            this.loadingScreenOpen = false;
            this.statusState = 'deleting';
            this.progressPercent = 0;
        },

        async executeDeletion() {
            this.confirmModalOpen = false;
            this.loadingScreenOpen = true;
            this.statusState = 'deleting';
            this.progressPercent = 15;
            this.stageMessage = 'Menghubungi database & mencari entri berkas...';

            // Animate stages smoothly
            this.intervalId = setInterval(() => {
                if (this.statusState === 'deleting') {
                    if (this.progressPercent < 85) {
                        this.progressPercent += Math.floor(Math.random() * 10) + 5;
                        if (this.progressPercent > 35 && this.progressPercent <= 65) {
                            this.stageMessage = 'Menghapus berkas digital (Pas Foto & PDF) dari server storage...';
                        } else if (this.progressPercent > 65) {
                            this.stageMessage = 'Membersihkan data pendaftaran ' + this.targetName + ' dari database...';
                        }
                    }
                }
            }, 180);

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const startTime = Date.now();
                // Origin-relative URL to prevent HTTP/HTTPS mixed content or redirect drops
                const deleteUrl = '/admin/alumni/' + this.targetId;
                const response = await fetch(deleteUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-HTTP-Method-Override': 'DELETE',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        _method: 'DELETE',
                        _token: csrfToken
                    })
                });

                const rawText = await response.text();
                let result = null;
                try {
                    result = JSON.parse(rawText);
                } catch (parseErr) {
                    console.error('Server non-JSON response:', rawText);
                    if (response.status === 405 || response.status === 404) {
                        throw new Error('Route penghapusan belum terdaftar di cPanel (Error ' + response.status + '). Pastikan file routes/web.php di cPanel sudah diperbarui.');
                    } else if (response.status === 419) {
                        throw new Error('Sesi halaman telah kedaluwarsa (Error 419). Silakan refresh halaman dan coba kembali.');
                    } else if (response.status === 520) {
                        throw new Error('Server web hosting menolak koneksi penghapusan (Error 520). Pastikan file app/Http/Controllers/AlumniController.php dan routes/web.php di cPanel sudah diperbarui ke versi terbaru.');
                    } else {
                        throw new Error('Server mengembalikan respon error (' + response.status + ').');
                    }
                }

                // Minimum 800ms visual duration
                const elapsed = Date.now() - startTime;
                if (elapsed < 800) {
                    await new Promise(r => setTimeout(r, 800 - elapsed));
                }

                if (this.intervalId) {
                    clearInterval(this.intervalId);
                    this.intervalId = null;
                }

                if (result && result.success) {
                    this.progressPercent = 100;
                    this.statusState = 'deleted';

                    // Fade out card in UI
                    const card = document.getElementById('card-alumni-' + this.targetId);
                    if (card) {
                        card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                    }

                    // Reload page after 1.8 seconds to refresh list & counts
                    setTimeout(() => {
                        window.location.reload();
                    }, 1800);
                } else {
                    this.statusState = 'error';
                    this.errorMessage = (result && result.message) ? result.message : ('Gagal menghapus data dari database (Status ' + response.status + ').');
                }
            } catch (err) {
                if (this.intervalId) {
                    clearInterval(this.intervalId);
                    this.intervalId = null;
                }
                this.statusState = 'error';
                this.errorMessage = err.message || 'Terjadi kesalahan jaringan atau server saat memproses penghapusan.';
            }
        }
    };
}
</script>
@endsection

