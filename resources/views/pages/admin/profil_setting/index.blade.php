@extends('layouts.admin')

@section('title', 'Kelola Menu Profil Website - Admin PPID')

@section('content')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<div class="max-w-6xl mx-auto space-y-8">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-gray-200">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-tosca-100 text-tosca-800 mb-2">
                Content Management System (CMS)
            </span>
            <h1 class="text-3xl font-black text-gray-900">Kelola Menu Profil</h1>
            <p class="text-gray-500 text-sm mt-1">Sesuaikan narasi Profil PPID, Visi & Misi, Maklumat Layanan, dan bagan Struktur Organisasi secara langsung tanpa coding.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('profil.ppid') }}" target="_blank"
                class="px-4 py-2 bg-white border border-gray-200 hover:border-tosca-400 text-gray-700 hover:text-tosca-700 text-xs font-bold rounded-xl shadow-xs transition-all flex items-center gap-1.5">
                <span>🌐</span> Lihat Profil di Web &nearr;
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 text-sm font-bold rounded-xl shadow-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-900 text-sm font-semibold rounded-xl space-y-1">
            <div class="font-bold flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                <span>Terdapat kesalahan pengisian data:</span>
            </div>
            <ul class="list-disc list-inside pl-2 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-8">

        <!-- ============================================================== -->
        <!-- 1. BAGAN STRUKTUR ORGANISASI (DIPRIORITASKAN & DILENGKAPI GAMBAR) -->
        <!-- ============================================================== -->
        @php
            $struktur = $settings['struktur'] ?? null;
            $isCustomStruktur = !empty($struktur?->gambar);
            $activeStrukturUrl = $isCustomStruktur ? asset('storage/' . $struktur->gambar) : asset('assets/images/soppid.jpeg');
        @endphp
        <div class="bg-white rounded-3xl p-6 md:p-8 border-2 border-tosca-100 shadow-sm space-y-6 relative overflow-hidden" id="section-struktur">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-2xl bg-tosca-600 text-white flex items-center justify-center font-black text-base shadow-sm">
                        🖼️
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">1. Struktur Organisasi PPID (Gambar & Keterangan)</h2>
                        <p class="text-xs text-gray-500">Sesuaikan gambar bagan susunan keanggotaan PPID yang tampil pada website</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('profil.struktur') }}" target="_blank"
                        class="px-3 py-1.5 bg-tosca-50 hover:bg-tosca-100 text-tosca-800 text-xs font-bold rounded-lg transition-colors flex items-center gap-1">
                        Lihat Halaman Publik &rarr;
                    </a>
                </div>
            </div>

            <!-- Tampilan Visual Gambar Bagan Saat Ini -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center gap-1.5">
                        <span>Gambar Bagan Aktif Saat Ini:</span>
                    </label>
                    <div>
                        @if ($isCustomStruktur)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold rounded-full">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Gambar Kustom Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-800 border border-blue-200 text-xs font-bold rounded-full">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                Gambar Bawaan Sistem (soppid.jpeg)
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-4 bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center text-center">
                    <div class="max-w-2xl w-full bg-white p-3 rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <img id="currentBaganImg" src="{{ $activeStrukturUrl }}" alt="Bagan Struktur Organisasi"
                            class="max-h-80 w-auto mx-auto object-contain rounded-lg">
                    </div>
                    <div class="mt-3 flex items-center gap-3 text-xs">
                        <a href="{{ $activeStrukturUrl }}" target="_blank" class="text-tosca-600 hover:text-tosca-800 font-bold hover:underline flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            Buka Gambar Resolusi Penuh &nearr;
                        </a>
                        @if ($isCustomStruktur)
                            <span class="text-gray-300">|</span>
                            <form action="{{ route('admin.profil-setting.hapus-gambar', 'struktur') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan gambar bagan struktur organisasi ke gambar bawaan sistem?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-bold hover:underline">
                                    Kembalikan ke Gambar Bawaan (soppid.jpeg)
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Form Edit & Unggah Gambar Baru -->
            <form action="{{ route('admin.profil-setting.update', 'struktur') }}" method="POST" enctype="multipart/form-data" class="space-y-4 pt-2">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Judul / Keterangan Bagan</label>
                        <input type="text" name="judul" value="{{ old('judul', $struktur->judul ?? 'Struktur Organisasi PPID Dinas Kepemudaan dan Olahraga Jawa Timur') }}" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Ganti / Unggah Gambar Baru (JPG/PNG/WEBP, Maks. 10MB)</label>
                        <input type="file" name="gambar" id="inputGambarBagan" accept=".jpg,.jpeg,.png,.webp" onchange="previewNewBagan(this)"
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-tosca-600 file:text-white hover:file:bg-tosca-700 cursor-pointer">
                    </div>
                </div>

                <!-- Preview Gambar Baru Terpilih (Sebelum Disimpan) -->
                <div id="wrapperPreviewBaru" class="hidden p-4 bg-tosca-50/70 border border-tosca-200 rounded-2xl space-y-2">
                    <div class="text-xs font-bold text-tosca-800 flex items-center justify-between">
                        <span>✨ Pratinjau Gambar Baru yang Akan Disimpan:</span>
                        <span id="previewBaruFilename" class="text-[11px] text-gray-500"></span>
                    </div>
                    <img id="imgPreviewBaru" src="" alt="Pratinjau Baru" class="max-h-72 w-auto mx-auto object-contain rounded-lg border border-tosca-300 bg-white p-2 shadow-xs">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Teks Narasi Penjelasan di Bawah Bagan</label>
                    <textarea name="konten" rows="3" placeholder="Tuliskan penjelasan singkat mengenai tata kelola struktur organisasi..."
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">{{ old('konten', $struktur->konten ?? '') }}</textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-tosca-600 hover:bg-tosca-700 text-white font-bold text-sm rounded-xl shadow-md transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Perubahan Struktur Organisasi
                    </button>
                </div>
            </form>
        </div>

        <!-- ============================================================== -->
        <!-- 2. HALAMAN PROFIL PPID -->
        <!-- ============================================================== -->
        @php $profil = $settings['profil_ppid'] ?? null; @endphp
        <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm space-y-4" id="section-ppid">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm">2</span>
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Halaman Profil PPID</h2>
                        <p class="text-xs text-gray-500">Deskripsi umum, landasan hukum, dan tugas PPID Dispora Jatim</p>
                    </div>
                </div>
                <a href="{{ route('profil.ppid') }}" target="_blank" class="text-xs text-blue-600 hover:underline font-semibold flex items-center gap-1">
                    Lihat di Web &rarr;
                </a>
            </div>

            <form id="formProfilPpid" action="{{ route('admin.profil-setting.update', 'profil_ppid') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Judul Halaman</label>
                        <input type="text" name="judul" value="{{ old('judul', $profil->judul ?? 'Profil PPID') }}" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Foto / Banner Pendukung (Opsional)</label>
                        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200 cursor-pointer">
                    </div>
                </div>

                @if (!empty($profil?->gambar))
                    <div class="p-2 bg-gray-50 rounded-xl border border-gray-200 flex items-center gap-4">
                        <img src="{{ asset('storage/' . $profil->gambar) }}" alt="Banner Profil" class="h-16 w-28 object-cover rounded-lg">
                        <div class="text-xs">
                            <span class="font-bold text-gray-700 block">Foto terpasang saat ini</span>
                            <span class="text-gray-400">Unggah file baru untuk menggantinya</span>
                        </div>
                    </div>
                @endif

                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Teks Narasi Lengkap Profil PPID (Rich Text Editor)</label>
                    <input type="hidden" name="konten" id="kontenProfilInput">
                    <div id="quillProfilEditor" class="bg-white rounded-b-xl border border-gray-200 min-h-[220px]">{!! clean(old('konten', $profil->konten ?? '')) !!}</div>
                    <span class="text-[11px] text-gray-400 block pt-1">💡 Mendukung format huruf tebal, miring, daftar poin (list), subjudul, dan tautan. Biarkan kosong jika ingin menggunakan teks bawaan standar.</span>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-tosca-600 hover:bg-tosca-700 text-white font-bold text-xs rounded-xl shadow transition-all">
                        Simpan Profil PPID
                    </button>
                </div>
            </form>
        </div>

        <!-- ============================================================== -->
        <!-- 3. VISI & MISI -->
        <!-- ============================================================== -->
        @php
            $visiMisi = $settings['visi_misi'] ?? null;
            $visiText = '';
            $misiText = '';
            if (!empty($visiMisi?->konten)) {
                $decoded = json_decode($visiMisi->konten, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $visiText = $decoded['visi'] ?? '';
                    $misiText = $decoded['misi'] ?? '';
                } else {
                    $visiText = $visiMisi->konten;
                }
            }
        @endphp
        <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm space-y-4" id="section-visimisi">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">3</span>
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Visi & Misi Pelayanan</h2>
                        <p class="text-xs text-gray-500">Sesuaikan kalimat Visi dan butir-butir Misi pelayanan informasi publik</p>
                    </div>
                </div>
                <a href="{{ route('profil.visi-misi') }}" target="_blank" class="text-xs text-emerald-600 hover:underline font-semibold flex items-center gap-1">
                    Lihat di Web &rarr;
                </a>
            </div>

            <form action="{{ route('admin.profil-setting.update', 'visi_misi') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Judul Halaman</label>
                    <input type="text" name="judul" value="{{ old('judul', $visiMisi->judul ?? 'Visi & Misi Pelayanan') }}" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Pernyataan Visi Pelayanan</label>
                    <textarea name="visi" rows="3" placeholder="Contoh: Terwujudnya Pelayanan Informasi Publik yang Transparan, Akuntabel, dan Inovatif..."
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">{{ old('visi', $visiText) }}</textarea>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Butir-Butir Misi (Tulis 1 Misi Per Baris)</label>
                    <textarea name="misi" rows="5" placeholder="Tuliskan setiap butir misi pada baris baru..."
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">{{ old('misi', $misiText) }}</textarea>
                    <span class="text-[11px] text-gray-400">💡 Sistem akan secara otomatis memberi nomor (1, 2, 3...) pada setiap baris misi di halaman web.</span>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-tosca-600 hover:bg-tosca-700 text-white font-bold text-xs rounded-xl shadow transition-all">
                        Simpan Visi & Misi
                    </button>
                </div>
            </form>
        </div>

        <!-- ============================================================== -->
        <!-- 4. MAKLUMAT PELAYANAN -->
        <!-- ============================================================== -->
        @php $maklumat = $settings['maklumat'] ?? null; @endphp
        <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm space-y-4" id="section-maklumat">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm">4</span>
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Maklumat Pelayanan Informasi</h2>
                        <p class="text-xs text-gray-500">Janji dan komitmen pimpinan beserta jajaran Dispora Jatim kepada publik</p>
                    </div>
                </div>
                <a href="{{ route('profil.maklumat') }}" target="_blank" class="text-xs text-amber-600 hover:underline font-semibold flex items-center gap-1">
                    Lihat di Web &rarr;
                </a>
            </div>

            <form action="{{ route('admin.profil-setting.update', 'maklumat') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Judul Pernyataan</label>
                    <input type="text" name="judul" value="{{ old('judul', $maklumat->judul ?? 'Maklumat Pelayanan') }}" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">
                </div>
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-700 uppercase">Teks Komitmen Maklumat Pelayanan</label>
                    <textarea name="konten" rows="4" placeholder="Tuliskan komitmen maklumat pelayanan publik..."
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-tosca-500 outline-none">{{ old('konten', $maklumat->konten ?? '') }}</textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-tosca-600 hover:bg-tosca-700 text-white font-bold text-xs rounded-xl shadow transition-all">
                        Simpan Maklumat
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quillProfil = new Quill('#quillProfilEditor', {
            theme: 'snow',
            placeholder: 'Tuliskan gambaran umum, dasar hukum, serta tugas dan tanggung jawab PPID Dispora Jatim...',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['blockquote'],
                    ['link', 'clean']
                ]
            }
        });

        const formProfil = document.getElementById('formProfilPpid');
        const kontenProfilInput = document.getElementById('kontenProfilInput');
        if (formProfil && kontenProfilInput) {
            formProfil.addEventListener('submit', function() {
                if (quillProfil.getText().trim().length === 0) {
                    kontenProfilInput.value = '';
                } else {
                    kontenProfilInput.value = quillProfil.root.innerHTML;
                }
            });
        }
    });

    // Live Image Preview untuk Bagan Struktur Organisasi Baru
    function previewNewBagan(input) {
        const file = input.files && input.files[0];
        const wrapper = document.getElementById('wrapperPreviewBaru');
        const img = document.getElementById('imgPreviewBaru');
        const filename = document.getElementById('previewBaruFilename');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                filename.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                wrapper.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            wrapper.classList.add('hidden');
        }
    }
</script>
@endsection
