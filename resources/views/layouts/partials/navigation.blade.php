<!-- SMK TI GLOBAL BADUNG Header Navigation -->
<header class="bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 relative border-b border-blue-700/50" x-data="{ open: false, searchOpen: false }">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0 bg-dots-pattern"></div>
    </div>

    <nav class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo and Brand - Centered and proportional -->
            <div class="flex items-center gap-4 lg:gap-6 flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group transition-transform duration-200 hover:scale-105" aria-label="Padma School - Beranda">
                    <!-- School Logo Placeholder -->
                    <div class="w-10 h-10 lg:w-12 lg:h-12 bg-white rounded-lg flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow duration-200">
                        <svg class="w-6 h-6 lg:w-8 lg:h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    <div class="text-left">
                        <h1 class="text-lg lg:text-xl font-bold text-white leading-tight">Padma School</h1>
                        <p class="text-xs lg:text-sm text-blue-100 font-medium">Excellence in Education</p>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation - Centered -->
            <div class="hidden lg:flex items-center justify-center flex-1 mx-8">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ request()->routeIs('home') ? 'text-white bg-white/20 shadow-md' : 'text-blue-100 hover:text-white hover:bg-white/10' }}"
                       aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">
                        <i class="fas fa-home mr-1"></i>Beranda
                    </a>
                    <a href="{{ route('news.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ request()->routeIs('news.index') ? 'text-white bg-white/20 shadow-md' : 'text-blue-100 hover:text-white hover:bg-white/10' }}"
                       aria-current="{{ request()->routeIs('news.index') ? 'page' : 'false' }}">
                        <i class="fas fa-newspaper mr-1"></i>Berita
                    </a>

                    <!-- Categories Dropdown -->
                    <div class="relative" x-data="{ openCat: false }" @keydown.escape.window="openCat=false">
                        <button type="button"
                                @click="openCat=!openCat"
                                :aria-expanded="openCat"
                                class="px-3 py-2 rounded-lg text-sm font-semibold flex items-center gap-1 transition-all duration-200 {{ request()->routeIs('categories.show') ? 'text-white bg-white/20 shadow-md' : 'text-blue-100 hover:text-white hover:bg-white/10' }}"
                                aria-label="Kategori Berita">
                            <i class="fas fa-tags"></i>
                            Kategori
                            <svg class="w-4 h-4 transition-transform duration-200" :class="openCat ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-cloak
                              x-show="openCat"
                              @click.outside="openCat=false"
                              x-transition:enter="transition ease-out duration-200"
                              x-transition:enter-start="opacity-0 transform scale-95"
                              x-transition:enter-end="opacity-100 transform scale-100"
                              x-transition:leave="transition ease-in duration-150"
                              x-transition:leave-start="opacity-100 transform scale-100"
                              x-transition:leave-end="opacity-0 transform scale-95"
                              class="absolute left-0 mt-3 w-64 bg-white rounded-xl shadow-xl border border-gray-200 z-[100] overflow-hidden">
                            <div class="p-2">
                                @php($cats = \App\Models\Category::select('name','slug')->orderBy('name')->get())
                                @foreach($cats as $cat)
                                    <a href="{{ route('categories.show', $cat->slug) }}"
                                       class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors duration-150 {{ request('category') === $cat->slug ? 'bg-blue-50 text-blue-700' : '' }}">
                                        <i class="fas fa-circle text-xs text-blue-500"></i>
                                        {{ $cat->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('pages.about') }}"
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ request()->routeIs('pages.about') ? 'text-white bg-white/20 shadow-md' : 'text-blue-100 hover:text-white hover:bg-white/10' }}"
                       aria-current="{{ request()->routeIs('pages.about') ? 'page' : 'false' }}">
                        <i class="fas fa-info-circle mr-1"></i>Tentang
                    </a>
                    <a href="{{ route('pages.contact') }}"
                       class="px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200 {{ request()->routeIs('pages.contact') ? 'text-white bg-white/20 shadow-md' : 'text-blue-100 hover:text-white hover:bg-white/10' }}"
                       aria-current="{{ request()->routeIs('pages.contact') ? 'page' : 'false' }}">
                        <i class="fas fa-envelope mr-1"></i>Kontak
                    </a>
                </div>
            </div>

            <!-- Right Side Actions - Balanced -->
            <div class="flex items-center gap-2 lg:gap-3 flex-shrink-0">
                <!-- Search Button (Mobile) -->
                <button type="button"
                        @click="searchOpen=!searchOpen"
                        class="lg:hidden p-2 rounded-lg text-blue-100 hover:text-white hover:bg-white/10 transition-all duration-200"
                        aria-label="Buka pencarian">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>

                <!-- Desktop Search - Optimized width -->
                <form action="{{ route('search') }}" method="GET" class="relative hidden lg:block" role="search" aria-label="Pencarian berita">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari berita..."
                           class="w-64 xl:w-72 pl-10 pr-4 py-2.5 text-sm bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-white/50 focus:bg-white/20 transition-all duration-200 backdrop-blur-sm"
                           aria-label="Cari berita">
                    <svg class="absolute left-3 top-3 h-4 w-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>

                <!-- Newsletter Button -->
                <!-- <a href="#newsletter"
                   class="hidden xl:inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-white/20 text-white border border-white/30 hover:bg-white/30 hover:border-white/50 transition-all duration-200 backdrop-blur-sm">
                    <i class="fas fa-envelope mr-1"></i>Langganan
                </a> -->

                <!-- Login Button (Prominent) -->
                @guest
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-bold bg-white text-blue-600 hover:bg-blue-50 hover:text-blue-700 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200"
                       aria-label="Masuk ke akun">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </a>
                @endguest

                @auth
                    <div class="relative" x-data="{ profileOpen: false }">
                        <button type="button"
                                @click="profileOpen=!profileOpen"
                                class="flex items-center gap-2 p-2 rounded-xl bg-white/10 border border-white/20 text-white hover:bg-white/20 transition-all duration-200 backdrop-blur-sm"
                                aria-label="Menu profil">
                            <!-- <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user text-sm"></i>
                            </div> -->
                            <span class="hidden xl:block text-sm font-medium">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="profileOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-cloak
                              x-show="profileOpen"
                              @click.outside="profileOpen=false"
                              x-transition:enter="transition ease-out duration-200"
                              x-transition:enter-start="opacity-0 transform scale-95 translate-y-1"
                              x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                              x-transition:leave="transition ease-in duration-150"
                              x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                              x-transition:leave-end="opacity-0 transform scale-95 translate-y-1"
                              class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-xl border border-gray-200 z-[100] overflow-hidden">
                            <div class="p-2">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors duration-150">
                                    <i class="fas fa-user text-blue-500"></i>
                                    Profil Saya
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors duration-150">
                                        <i class="fas fa-tachometer-alt text-blue-500"></i>
                                        Dashboard Admin
                                    </a>
                                @endif
                                <hr class="my-2 border-gray-200">
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors duration-150 text-left">
                                        <i class="fas fa-sign-out-alt"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth

                <!-- Mobile Menu Button -->
                <button type="button"
                        class="lg:hidden p-2 rounded-lg text-blue-100 hover:text-white hover:bg-white/10 transition-all duration-200"
                        @click="open=!open"
                        :aria-expanded="open"
                        aria-label="Buka menu navigasi">
                    <svg class="h-6 w-6 transition-transform duration-200" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Search Bar -->
        <div x-cloak
              x-show="searchOpen"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 -translate-y-2"
              x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0"
              x-transition:leave-end="opacity-0 -translate-y-2"
              class="lg:hidden pb-4">
            <form action="{{ route('search') }}" method="GET" role="search" aria-label="Pencarian berita">
                <div class="relative">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari berita..."
                           class="w-full pl-11 pr-4 py-3 text-sm bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-white/50 focus:bg-white/20 transition-all duration-200 backdrop-blur-sm"
                           aria-label="Cari berita">
                    <svg class="absolute left-3.5 top-3.5 h-4 w-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </form>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-cloak
              x-show="open"
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 transform -translate-y-4"
              x-transition:enter-end="opacity-100 transform translate-y-0"
              x-transition:leave="transition ease-in duration-200"
              x-transition:leave-start="opacity-100 transform translate-y-0"
              x-transition:leave-end="opacity-0 transform -translate-y-4"
              class="lg:hidden border-t border-white/20 mt-4 pt-4 pb-6">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-colors duration-150 {{ request()->routeIs('home') ? 'bg-white/20' : '' }}">
                    <i class="fas fa-home w-5 text-center"></i>Beranda
                </a>
                <a href="{{ route('news.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-colors duration-150 {{ request()->routeIs('news.index') ? 'bg-white/20' : '' }}">
                    <i class="fas fa-newspaper w-5 text-center"></i>Berita
                </a>

                <!-- Mobile Categories -->
                <div class="px-4">
                    <p class="text-sm font-semibold text-blue-100 mb-2 flex items-center gap-2">
                        <i class="fas fa-tags"></i>Kategori
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        @php($cats = \App\Models\Category::select('name','slug')->orderBy('name')->get())
                        @foreach($cats as $cat)
                            <a href="{{ route('categories.show', $cat->slug) }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-blue-100 hover:text-white hover:bg-white/10 transition-colors duration-150">
                                <i class="fas fa-circle text-xs"></i>{{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('pages.about') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-colors duration-150 {{ request()->routeIs('pages.about') ? 'bg-white/20' : '' }}">
                    <i class="fas fa-info-circle w-5 text-center"></i>Tentang
                </a>
                <a href="{{ route('pages.contact') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-colors duration-150 {{ request()->routeIs('pages.contact') ? 'bg-white/20' : '' }}">
                    <i class="fas fa-envelope w-5 text-center"></i>Kontak
                </a>

                <!-- Mobile Auth Links -->
                <div class="border-t border-white/20 mt-4 pt-4 px-4">
                    @auth
                        <div class="space-y-2">
                            <p class="text-sm text-blue-100 font-medium">{{ auth()->user()->name }}</p>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-white hover:bg-white/10 transition-colors duration-150">
                                <i class="fas fa-user w-5 text-center"></i>Profil Saya
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-white hover:bg-white/10 transition-colors duration-150">
                                    <i class="fas fa-tachometer-alt w-5 text-center"></i>Dashboard Admin
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="flex items-center gap-3 w-full px-4 py-2 rounded-lg text-red-300 hover:text-red-100 hover:bg-red-500/20 transition-colors duration-150 text-left">
                                    <i class="fas fa-sign-out-alt w-5 text-center"></i>Keluar
                                </button>
                            </form>
                        </div>
                    @endauth

                    @guest
                        <div class="flex gap-3">
                            <a href="{{ route('login') }}" class="flex-1 px-4 py-2 rounded-lg bg-white text-blue-600 font-semibold text-center hover:bg-blue-50 transition-colors duration-150">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="flex-1 px-4 py-2 rounded-lg border border-white/30 text-white font-semibold text-center hover:bg-white/10 transition-colors duration-150">
                                Daftar
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</header>
