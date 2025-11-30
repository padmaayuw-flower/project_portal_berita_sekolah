@extends('layouts.app')

@section('title', 'Tentang SMK TI Bali Global')

@section('content')
<!-- Hero Section -->
<section class="bg-linear-to-r from-blue-600 to-indigo-700 text-white py-20">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">
            Tentang <span class="text-transparent bg-clip-text bg-linear-to-r from-yellow-300 to-orange-300">SMK TI Bali Global</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto">
            Sekolah Menengah Kejuruan Teknologi Informasi terkemuka di Badung, Bali. 
            Menghasilkan lulusan berkualitas di bidang IT dengan standar industri global.
        </p>
    </div>
</section>

<!-- Main Content -->
<div class="container mx-auto px-6 py-16 max-w-6xl">
    <!-- School Profile -->
    <section class="mb-20">
        <div class="prose prose-lg max-w-none">
            <h2 class="text-3xl font-bold mb-6 text-gray-900">Profil Sekolah</h2>
            <p class="text-white leading-relaxed mb-4">
                SMK TI Bali Global adalah sekolah menengah kejuruan yang berfokus pada pendidikan teknologi informasi dan komunikasi.
                Didirikan dengan visi menjadi pusat pendidikan IT terdepan di Bali, kami berkomitmen untuk menghasilkan lulusan
                yang kompeten, kreatif, dan siap menghadapi tantangan industri digital.
            </p>
            <p class="text-white leading-relaxed">
                Dengan fasilitas modern dan tenaga pengajar berpengalaman, kami menawarkan tiga jurusan unggulan: Rekayasa Perangkat Lunak (RPL),
                Teknik Komputer dan Jaringan (TKJ), dan Multimedia (MM). Setiap program dirancang dengan kurikulum yang relevan dengan
                kebutuhan industri dan dilengkapi dengan praktik kerja lapangan.
            </p>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="mb-20">
        <h2 class="text-3xl font-bold mb-8 text-white">Visi & Misi</h2>
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Vision -->
            <div class="bg-blue-50 rounded-2xl p-8 border border-blue-200">
                <div class="w-16 h-16 bg-blue-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Visi</h3>
                <p class="text-gray-700 leading-relaxed">
                    Menjadi sekolah menengah kejuruan teknologi informasi terdepan di Bali yang menghasilkan lulusan 
                    kompeten, berkarakter, dan siap bersaing di tingkat nasional dan internasional pada tahun 2030.
                </p>
            </div>

            <!-- Mission -->
            <div class="bg-orange-50 rounded-2xl p-8 border border-orange-200">
                <div class="w-16 h-16 bg-orange-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Misi</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-orange-600 mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Menyelenggarakan pendidikan berbasis kompetensi dan industri</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-orange-600 mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Mengembangkan kurikulum yang adaptif terhadap perkembangan teknologi</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-orange-600 mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Membangun kemitraan dengan industri untuk link and match</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-orange-600 mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Membentuk karakter siswa yang berintegritas dan profesional</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Programs -->
    <section class="mb-20">
        <h2 class="text-3xl font-bold mb-8 text-white">Program Keahlian</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <!-- RPL -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300 border border-gray-200">
                <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Rekayasa Perangkat Lunak</h3>
                <p class="text-gray-600 mb-4">Fokus pada pengembangan aplikasi web, mobile, dan desktop dengan berbagai bahasa pemrograman modern.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs rounded-full">Web Dev</span>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs rounded-full">Mobile App</span>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs rounded-full">Database</span>
                </div>
            </div>

            <!-- TKJ -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300 border border-gray-200">
                <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Teknik Komputer & Jaringan</h3>
                <p class="text-gray-600 mb-4">Spesialisasi dalam infrastruktur jaringan, sistem komputer, dan keamanan cyber security.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-green-50 text-green-600 text-xs rounded-full">Networking</span>
                    <span class="px-3 py-1 bg-green-50 text-green-600 text-xs rounded-full">Security</span>
                    <span class="px-3 py-1 bg-green-50 text-green-600 text-xs rounded-full">Server</span>
                </div>
            </div>

            <!-- MM -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-shadow duration-300 border border-gray-200">
                <div class="w-14 h-14 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Multimedia</h3>
                <p class="text-gray-600 mb-4">Mengembangkan kreativitas dalam desain grafis, video production, animasi, dan konten digital.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-purple-50 text-purple-600 text-xs rounded-full">Design</span>
                    <span class="px-3 py-1 bg-purple-50 text-purple-600 text-xs rounded-full">Video</span>
                    <span class="px-3 py-1 bg-purple-50 text-purple-600 text-xs rounded-full">Animation</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities -->
    <section class="mb-20">
        <h2 class="text-3xl font-bold mb-8 text-white">Fasilitas</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-white mb-2">Lab Komputer Modern</h4>
                <p class="text-sm text-white">Dengan 150+ unit PC terbaru</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-white mb-2">Internet Cepat</h4>
                <p class="text-sm text-white">Dedicated 100 Mbps</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-white mb-2">Perpustakaan Digital</h4>
                <p class="text-sm text-white">E-book & jurnal online</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-white mb-2">Ruang Kelas AC</h4>
                <p class="text-sm text-white">Nyaman & kondusif</p>
            </div>
        </div>
    </section>

    <!-- Accreditation -->
    <section>
        <div class="bg-linear-to-r from-blue-600 to-indigo-700 rounded-2xl p-10 text-white text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-full mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
            </div>
            <h3 class="text-3xl font-bold mb-3">Akreditasi A (Unggul)</h3>
            <p class="text-xl text-blue-100 mb-2">Dari Badan Akreditasi Nasional Sekolah/Madrasah (BAN-SM)</p>
            <p class="text-blue-200">Periode 2024 - 2029</p>
        </div>
    </section>
</div>
@endsection
