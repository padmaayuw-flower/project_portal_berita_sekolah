@extends('layouts.app')

@php
    $title = 'Tentang Padma School';
    $description = 'Pelajari lebih lanjut tentang Padma School, sekolah menengah kejuruan teknologi informasi terkemuka di Bali yang menghasilkan lulusan berkualitas siap kerja.';
    $keywords = 'tentang Padma School, profil sekolah, visi misi, program keahlian, fasilitas sekolah, akreditasi';
    $image = asset('images/og-about.jpg');
    $type = 'website';

    // Structured data for about page
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => 'Padma School',
        'description' => $description,
        'url' => url()->current(),
        'logo' => asset('images/logo.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Badung',
            'addressRegion' => 'Bali',
            'addressCountry' => 'ID'
        ],
        'educationalCredentialAwarded' => 'SMK Diploma',
        'hasEducationalUse' => 'Vocational Education',
        'teaches' => ['Software Engineering', 'Computer Networks', 'Multimedia']
    ];
@endphp

@section('content')
<!-- Hero Section -->
<section class="bg-linear-to-br from-blue-50 via-white to-indigo-50 py-16">
    <div class="container mx-auto px-6">
        <div class="text-center max-w-4xl mx-auto">
            <!-- School Logo/Icon -->
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-2xl mb-6">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                </svg>
            </div>

            <!-- Main Title -->
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Tentang <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">Padma School</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Sekolah Menengah Kejuruan Teknologi Informasi terkemuka di Badung, Bali yang berkomitmen menghasilkan lulusan berkualitas dan siap bersaing di dunia kerja digital.
            </p>

            <!-- Quick Stats -->
            <div class="flex flex-wrap justify-center gap-8 mb-8">
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600 mb-1">150+</div>
                    <div class="text-sm text-gray-500">Siswa Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-indigo-600 mb-1">25+</div>
                    <div class="text-sm text-gray-500">Tenaga Pengajar</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-purple-600 mb-1">3</div>
                    <div class="text-sm text-gray-500">Program Keahlian</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600 mb-1">A</div>
                    <div class="text-sm text-gray-500">Akreditasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Breadcrumbs -->
<!-- <section class="bg-white border-b border-gray-200 py-4">
    <div class="container mx-auto px-6">
        <nav class="flex items-center text-sm" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-2">
                <li>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-blue-600 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li aria-hidden="true">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </li>
                <li class="text-gray-900 font-medium" aria-current="page">
                    Tentang Sekolah
                </li>
            </ol>
        </nav>
    </div>
</section> -->

<!-- School Profile Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Profil Sekolah</h2>
            <p class="text-gray-600 max-w-3xl mx-auto">
                SMK TI Bali Global adalah sekolah menengah kejuruan yang berfokus pada pendidikan teknologi informasi dan komunikasi dengan standar industri global.
            </p>
        </div>

        <div class="bg-gray-50 rounded-2xl p-8 md:p-12">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Komitmen Kami</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Didirikan dengan visi menjadi pusat pendidikan IT terdepan di Bali, kami berkomitmen untuk menghasilkan lulusan yang kompeten, kreatif, dan siap menghadapi tantangan industri digital.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Dengan fasilitas modern dan tenaga pengajar berpengalaman, kami menawarkan kurikulum yang relevan dengan kebutuhan industri dan dilengkapi dengan praktik kerja lapangan yang berkualitas.
                    </p>
                </div>
                <div class="text-center">
                    <div class="w-32 h-32 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-500">Didukung Fasilitas Modern</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Visi & Misi</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Landasan filosofis yang memandu setiap langkah pengembangan sekolah kami
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Vision -->
            <div class="bg-white rounded-xl p-8 shadow-md border border-gray-100">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Visi</h3>
                <p class="text-gray-600 leading-relaxed">
                    Menjadi sekolah menengah kejuruan teknologi informasi terdepan di Bali yang menghasilkan lulusan kompeten, berkarakter, dan siap bersaing di tingkat nasional dan internasional pada tahun 2030.
                </p>
            </div>

            <!-- Mission -->
            <div class="bg-white rounded-xl p-8 shadow-md border border-gray-100">
                <div class="w-16 h-16 bg-indigo-100 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Misi</h3>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-gray-600">Menyelenggarakan pendidikan berbasis kompetensi dan industri</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-gray-600">Mengembangkan kurikulum yang adaptif terhadap perkembangan teknologi</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-gray-600">Membangun kemitraan dengan industri untuk link and match</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <span class="text-gray-600">Membentuk karakter siswa yang berintegritas dan profesional</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Program Keahlian</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Tiga jurusan unggulan yang dirancang untuk mempersiapkan siswa menghadapi dunia kerja digital
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- RPL -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-200 transition-colors duration-300">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Rekayasa Perangkat Lunak</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Fokus pada pengembangan aplikasi web, mobile, dan desktop dengan berbagai bahasa pemrograman modern.
                </p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs rounded-full">Web Development</span>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs rounded-full">Mobile Apps</span>
                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs rounded-full">Database</span>
                </div>
            </div>

            <!-- TKJ -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-200 transition-colors duration-300">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Teknik Komputer & Jaringan</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Spesialisasi dalam infrastruktur jaringan, sistem komputer, dan keamanan cyber security.
                </p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-green-50 text-green-600 text-xs rounded-full">Networking</span>
                    <span class="px-3 py-1 bg-green-50 text-green-600 text-xs rounded-full">Security</span>
                    <span class="px-3 py-1 bg-green-50 text-green-600 text-xs rounded-full">Server Admin</span>
                </div>
            </div>

            <!-- MM -->
            <div class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-purple-200 transition-colors duration-300">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Multimedia</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Mengembangkan kreativitas dalam desain grafis, video production, animasi, dan konten digital.
                </p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-purple-50 text-purple-600 text-xs rounded-full">Graphic Design</span>
                    <span class="px-3 py-1 bg-purple-50 text-purple-600 text-xs rounded-full">Video Editing</span>
                    <span class="px-3 py-1 bg-purple-50 text-purple-600 text-xs rounded-full">Animation</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Fasilitas Modern</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Lingkungan belajar yang mendukung pengembangan kompetensi siswa dengan teknologi terkini
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 text-center group hover:shadow-lg transition-shadow duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition-colors duration-300">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-900 mb-2">Lab Komputer Modern</h4>
                <p class="text-gray-600 text-sm">150+ unit PC terbaru dengan spesifikasi tinggi</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 text-center group hover:shadow-lg transition-shadow duration-300">
                <div class="w-16 h-16 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:bg-indigo-200 transition-colors duration-300">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-900 mb-2">Internet Cepat</h4>
                <p class="text-gray-600 text-sm">Dedicated 100 Mbps untuk kebutuhan belajar</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 text-center group hover:shadow-lg transition-shadow duration-300">
                <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:bg-green-200 transition-colors duration-300">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-900 mb-2">Perpustakaan Digital</h4>
                <p class="text-gray-600 text-sm">E-book & jurnal online lengkap</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 text-center group hover:shadow-lg transition-shadow duration-300">
                <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition-colors duration-300">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-900 mb-2">Ruang Kelas AC</h4>
                <p class="text-gray-600 text-sm">Nyaman & kondusif untuk belajar</p>
            </div>
        </div>
    </div>
</section>

<!-- Accreditation Section -->
<section class="py-16 bg-linear-to-r from-blue-600 to-indigo-600">
    <div class="container mx-auto px-6 max-w-4xl">
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 md:p-12 text-center text-white">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-full mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
            </div>
            <h3 class="text-3xl font-bold mb-3">Akreditasi A (Unggul)</h3>
            <p class="text-xl text-blue-100 mb-4">Dari Badan Akreditasi Nasional Sekolah/Madrasah (BAN-SM)</p>
            <div class="inline-block bg-white/20 rounded-lg px-4 py-2">
                <p class="text-blue-200 font-medium">Periode 2024 - 2029</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 max-w-4xl text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Bergabunglah dengan Kami</h2>
        <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
            Jadilah bagian dari komunitas Padma School dan wujudkan masa depan digital Anda
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('pages.contact') }}" class="inline-flex items-center px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Hubungi Kami
            </a>
            <a href="{{ route('news.index') }}" class="inline-flex items-center px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-blue-500 hover:text-blue-600 transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
                Lihat Berita
            </a>
        </div>
    </div>
</section>
@endsection
