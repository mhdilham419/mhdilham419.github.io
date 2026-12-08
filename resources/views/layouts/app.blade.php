<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MM Rent & Tour — Paket Wisata, Glamping & Rental Mobil Sumatera Barat')</title>
    <meta name="description" content="@yield('meta_description', 'Layanan paket wisata Sumatera Barat, glamping alam, dan rental mobil terpercaya dengan driver profesional.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            900: '#064e3b',
                        },
                        accent: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        @keyframes pageLoadProgress {
            0% { width: 0%; opacity: 1; }
            70% { width: 85%; opacity: 1; }
            100% { width: 100%; opacity: 0; }
        }
        #top-loader {
            animation: pageLoadProgress 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes fadeUpIn {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-hero {
            animation: fadeUpIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .animate-hero-delay {
            animation: fadeUpIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;
        }

        .reveal-item {
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal-pending {
            opacity: 0;
            transform: translateY(18px);
        }
        .reveal-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            #top-loader, .animate-hero, .animate-hero-delay, .reveal-item {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-100 selection:text-brand-900" x-data="{ mobileMenu: false }">
    <div id="top-loader" aria-hidden="true" class="fixed top-0 left-0 h-[3px] bg-gradient-to-r from-brand-500 via-accent-400 to-emerald-400 z-50 pointer-events-none"></div>
    @php
        $company = \App\Support\DummyCatalog::company();
        $waBase = 'https://wa.me/' . $company['whatsapp_number'];
    @endphp

    <!-- Top Info Bar -->
    <div class="bg-brand-900 text-emerald-50 text-xs py-2 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span>📍 {{ $company['address'] }}</span>
                <span>🕒 {{ $company['hours'] }}</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ $waBase }}?text={{ urlencode('Halo MM Rent & Tour, saya ingin bertanya mengenai paket wisata dan layanan rental mobil.') }}" target="_blank" class="hover:text-accent-400 transition font-medium">
                    WhatsApp: {{ $company['phone_display'] }}
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 md:h-20 gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    @if(!request()->routeIs('home'))
                        @php
                            $mobileBackUrl = request()->routeIs('packages.show')
                                ? route('packages.index')
                                : (request()->routeIs('blog.show') ? route('blog.index') : route('home'));
                        @endphp
                        <a href="{{ $mobileBackUrl }}"
                           aria-label="Kembali"
                           class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 hover:bg-brand-50 hover:text-brand-700 shrink-0 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    @endif
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0">
                        <div class="w-9 h-9 md:w-10 md:h-10 rounded-xl bg-gradient-to-br from-brand-600 to-teal-700 text-white flex items-center justify-center font-extrabold text-base md:text-lg shadow-sm group-hover:scale-105 transition shrink-0">
                            MM
                        </div>
                        <div class="truncate">
                            <span class="block font-extrabold text-slate-900 leading-none text-sm sm:text-base md:text-lg truncate">MM Rent &amp; Tour</span>
                            <span class="block text-[10px] md:text-[11px] font-medium text-brand-700 tracking-wide mt-0.5 truncate">EXPLORE SUMATERA BARAT</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand-700' : 'hover:text-brand-600' }} transition">Beranda</a>
                    <a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*') ? 'text-brand-700' : 'hover:text-brand-600' }} transition">Paket Wisata</a>
                    <a href="{{ route('rentals.index') }}" class="{{ request()->routeIs('rentals.*') ? 'text-brand-700' : 'hover:text-brand-600' }} transition">Rental Mobil</a>
                    <a href="{{ route('glamping.index') }}" class="{{ request()->routeIs('glamping.*') ? 'text-brand-700' : 'hover:text-brand-600' }} transition">Glamping</a>
                    <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'text-brand-700' : 'hover:text-brand-600' }} transition">Blog</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-brand-700' : 'hover:text-brand-600' }} transition">Kontak</a>
                </nav>

                <!-- CTA & Mobile Toggle -->
                <div class="flex items-center gap-3">
                    <a href="{{ $waBase }}?text={{ urlencode('Halo MM Rent & Tour, saya ingin konsultasi rencana liburan / sewa mobil.') }}"
                       target="_blank"
                       class="hidden sm:inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                        <span>Konsultasi Gratis</span>
                    </a>
                    <button @click="mobileMenu = !mobileMenu"
                            type="button"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenu" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 shadow-lg">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">Beranda</a>
            <a href="{{ route('packages.index') }}" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">Paket Wisata</a>
            <a href="{{ route('rentals.index') }}" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">Rental Mobil</a>
            <a href="{{ route('glamping.index') }}" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">Glamping</a>
            <a href="{{ route('blog.index') }}" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">Blog</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg font-semibold text-slate-700 hover:bg-brand-50 hover:text-brand-700">Kontak</a>
            <a href="{{ $waBase }}?text={{ urlencode('Halo MM Rent & Tour, saya ingin konsultasi rencana liburan / sewa mobil.') }}" target="_blank" class="block text-center bg-brand-600 text-white font-semibold py-2.5 rounded-xl mt-2">
                Chat WhatsApp Sekarang
            </a>
        </div>
    </header>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 mt-8 sm:mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-10">
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-2.5 mb-2.5 sm:mb-4">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center font-extrabold text-sm sm:text-base">MM</div>
                    <span class="font-extrabold text-white text-base sm:text-lg">MM Rent &amp; Tour</span>
                </div>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Penyedia paket wisata Sumatera Barat, pengalaman glamping alam, serta sewa mobil terpercaya dengan driver lokal berpengalaman.
                </p>
            </div>
            <div>
                <h3 class="text-white font-bold text-sm sm:text-base mb-2.5 sm:mb-4">Layanan Kami</h3>
                <ul class="space-y-2 sm:space-y-2.5 text-xs sm:text-sm">
                    <li><a href="{{ route('packages.index') }}" class="hover:text-brand-400 transition">Paket Wisata Private &amp; Open Trip</a></li>
                    <li><a href="{{ route('rentals.index') }}" class="hover:text-brand-400 transition">Rental Mobil &amp; Bus Pariwisata</a></li>
                    <li><a href="{{ route('glamping.index') }}" class="hover:text-brand-400 transition">Glamping Danau &amp; Lembah</a></li>
                    <li class="hidden sm:list-item"><a href="{{ route('packages.index', ['kategori' => 'group-tour']) }}" class="hover:text-brand-400 transition">Corporate Gathering &amp; Outing</a></li>
                </ul>
            </div>
            <div class="hidden sm:block">
                <h3 class="text-white font-bold text-sm sm:text-base mb-3 sm:mb-4">Informasi</h3>
                <ul class="space-y-2 sm:space-y-2.5 text-xs sm:text-sm">
                    <li><a href="{{ route('blog.index') }}" class="hover:text-brand-400 transition">Blog &amp; Panduan Wisata</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-400 transition">Hubungi Kami &amp; Lokasi Kantor</a></li>
                    <li><a href="{{ route('packages.index') }}" class="hover:text-brand-400 transition">Cara Pemesanan &amp; Syarat</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold text-sm sm:text-base mb-2.5 sm:mb-4">Kontak Resmi</h3>
                <ul class="space-y-2 sm:space-y-2.5 text-xs sm:text-sm text-slate-400">
                    <li class="hidden sm:list-item">📍 {{ $company['address'] }}</li>
                    <li>
                        <a href="{{ $waBase }}?text={{ urlencode('Halo MM Rent & Tour, saya ingin bertanya mengenai layanan paket wisata dan rental mobil.') }}" target="_blank" class="hover:text-brand-400 transition">
                            📞 {{ $company['phone_display'] }}
                        </a>
                    </li>
                    <li class="hidden sm:list-item">✉️ {{ $company['email'] }}</li>
                    <li>📸 Instagram: {{ $company['instagram'] }}</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 pt-4 pb-16 sm:pb-6 px-4 text-center text-[11px] sm:text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ $company['name'] }}<span class="hidden sm:inline">. Prototype Kerangka Website Travel berbasis Laravel</span>.
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="{{ $waBase }}?text={{ urlencode('Halo MM Rent & Tour, saya mau tanya info paket wisata / rental mobil.') }}"
       target="_blank"
       class="fixed bottom-4 right-4 sm:bottom-5 sm:right-5 z-50 inline-flex items-center gap-1.5 sm:gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-full shadow-lg shadow-emerald-900/20 transition transform hover:-translate-y-0.5">
        <span class="sm:hidden">💬 WhatsApp</span>
        <span class="hidden sm:inline">💬 Chat WhatsApp</span>
    </a>

    <script>
        (function () {
            const items = document.querySelectorAll('[data-reveal]');
            if (!items.length || !('IntersectionObserver' in window)) return;

            items.forEach((el, idx) => {
                const rect = el.getBoundingClientRect();
                if (rect.top > window.innerHeight * 0.95) {
                    el.classList.add('reveal-item', 'reveal-pending');
                    const delay = el.dataset.revealDelay || ((idx % 4) * 60);
                    el.style.transitionDelay = delay + 'ms';
                }
            });

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('reveal-pending');
                        entry.target.classList.add('reveal-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

            items.forEach((el) => {
                if (el.classList.contains('reveal-pending')) observer.observe(el);
            });
        })();
    </script>
</body>
</html>
