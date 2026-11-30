@extends('layouts.app')

@section('title', 'Profil PPID - Dispora Jatim')

@section('content')
    <div class="max-w-4xl mx-auto space-y-8">

        <div class="text-center pb-6 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $setting->judul ?? 'Profil PPID' }}</h1>
            <p class="text-gray-500">Pejabat Pengelola Informasi dan Dokumentasi (PPID) Dinas Kepemudaan dan Olahraga Provinsi Jawa Timur</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-10">
            @if (!empty($setting) && !empty($setting->gambar))
                <div class="mb-6 rounded-2xl overflow-hidden shadow-sm">
                    <img src="{{ asset('storage/' . $setting->gambar) }}" alt="{{ $setting->judul }}" class="w-full max-h-96 object-cover">
                </div>
            @endif

            <div class="prose max-w-none text-gray-700 leading-relaxed space-y-6 text-justify">
                @if (!empty($setting) && !empty($setting->konten))
                    <div class="text-base leading-relaxed text-gray-700 [&_ul]:list-disc [&_ul]:list-inside [&_ul]:space-y-2 [&_ol]:list-decimal [&_ol]:list-inside [&_ol]:space-y-2 [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-tosca-700 [&_h2]:mt-6 [&_h2]:mb-3 [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-tosca-700 [&_h3]:mt-6 [&_h3]:mb-3 [&_a]:text-tosca-600 [&_a]:underline [&_p]:mb-4">
                        @if ($setting->konten !== strip_tags($setting->konten))
                            {!! clean($setting->konten) !!}
                        @else
                            {!! nl2br(e($setting->konten)) !!}
                        @endif
                    </div>
                @else
                    <p>
                        Berdasarkan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik, setiap Badan Publik
                        diwajibkan untuk menunjuk Pejabat Pengelola Informasi dan Dokumentasi (PPID). Kehadiran PPID bertujuan
                        untuk memastikan bahwa masyarakat dapat mengakses informasi publik secara cepat, tepat waktu, biaya
                        ringan, dan dengan cara yang sederhana.
                    </p>

                    <p>
                        Di lingkungan <strong>Dinas Kepemudaan dan Olahraga (Dispora) Provinsi Jawa Timur</strong>, PPID
                        dibentuk sebagai wujud komitmen nyata terhadap transparansi birokrasi dan tata kelola pemerintahan yang
                        baik <em>(Good Corporate Governance)</em>. PPID Dispora Jatim bertanggung jawab di bidang penyimpanan,
                        pendokumentasian, penyediaan, dan/atau pelayanan informasi publik di sektor kepemudaan dan keolahragaan.
                    </p>

                    <h3 class="text-xl font-bold text-tosca-700 mt-8 mb-4 border-l-4 border-tosca-500 pl-3">Tugas dan Tanggung Jawab PPID</h3>
                    <ul class="list-disc list-inside space-y-2 marker:text-tosca-500 pl-2">
                        <li>Penyediaan, penyimpanan, pendokumentasian, dan pengamanan informasi.</li>
                        <li>Pelayanan informasi sesuai dengan aturan yang berlaku.</li>
                        <li>Pelayanan informasi publik yang cepat, tepat, dan sederhana.</li>
                        <li>Penetapan prosedur operasional penyebarluasan informasi publik.</li>
                        <li>Pengujian konsekuensi terhadap informasi yang dikecualikan.</li>
                        <li>Pengklasifikasian informasi dan/atau pengubahannya.</li>
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
