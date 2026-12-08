@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-brand-900 text-white">
    <img src="{{ asset('images/ngarai-sianok-hero.jpg') }}"
         alt="Pemandangan alam Ngarai Sianok dan Gunung Singgalang, Sumatera Barat"
         onerror="this.style.display='none'"
         class="absolute inset-0 w-full h-full object-cover object-center scale-[1.02]">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-brand-900/75 to-slate-900/55"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-slate-950/35"></div>
    <div class="hidden sm:flex items-center gap-1.5 absolute bottom-4 right-6 z-10 bg-slate-950/60 backdrop-blur-sm border border-white/15 text-white/90 text-[11px] font-medium px-3 py-1 rounded-full">
        <span>📍 Ngarai Sianok, Sumatera Barat</span>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16 md:py-24 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-10 items-center">
        <div class="lg:col-span-7 space-y-3.5 sm:space-y-6 animate-hero">
            <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20 text-emerald-100 text-[11px] sm:text-xs font-semibold px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full">
                <span class="sm:hidden">✨ Wisata &amp; Rental Sumbar</span>
                <span class="hidden sm:inline">✨ Tour Organizer, Glamping &amp; Rental Mobil Terlengkap</span>
            </span>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight drop-shadow-sm">
                Jelajahi Keindahan <span class="text-accent-400">Sumatera Barat</span> Tanpa Ribet
            </h1>
            <p class="text-slate-100/90 text-xs sm:text-lg max-w-2xl leading-relaxed line-clamp-2 sm:line-clamp-none">
                Dari Private Trip keluarga ke Bukittinggi &amp; Lembah Harau, Island Hopping Pulau Mandeh, Glamping di tepi danau, hingga sewa mobil tahun muda bersama driver lokal ramah.
            </p>
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2.5 sm:gap-3 pt-1 sm:pt-2">
                <a href="{{ route('packages.index') }}"
                   class="text-center bg-accent-500 hover:bg-accent-400 text-slate-950 font-bold text-xs sm:text-sm px-4 py-2.5 sm:px-6 sm:py-3.5 rounded-xl shadow-lg transition">
                    Lihat Paket Wisata
                </a>
                <a href="{{ route('rentals.index') }}"
                   class="text-center bg-white/15 backdrop-blur-sm hover:bg-white/25 border border-white/25 text-white font-semibold text-xs sm:text-sm px-4 py-2.5 sm:px-6 sm:py-3.5 rounded-xl transition">
                    Cek Tarif Rental
                </a>
            </div>
            <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-3 sm:pt-6 border-t border-white/15 max-w-lg">
                <div>
                    <p class="text-base sm:text-2xl font-extrabold text-white">500+</p>
                    <p class="text-[10px] sm:text-xs text-slate-200">Rombongan Puas</p>
                </div>
                <div>
                    <p class="text-base sm:text-2xl font-extrabold text-white">4.9★</p>
                    <p class="text-[10px] sm:text-xs text-slate-200">Rating Pelanggan</p>
                </div>
                <div>
                    <p class="text-base sm:text-2xl font-extrabold text-white">24/7</p>
                    <p class="text-[10px] sm:text-xs text-slate-200">Konsultasi Trip</p>
                </div>
            </div>
        </div>

        <!-- Quick Trip Finder Card -->
        <div class="lg:col-span-5 animate-hero-delay">
            <div class="bg-white/95 backdrop-blur-md text-slate-800 rounded-2xl p-3 sm:p-6 shadow-2xl border border-white/60">
                <h2 class="hidden sm:block text-lg font-extrabold text-slate-900 mb-1">Cari Paket atau Sewa Mobil</h2>
                <p class="hidden sm:block text-xs text-slate-500 mb-5">Temukan rencana liburan yang pas dengan jadwal &amp; anggaran Anda.</p>

                <form action="{{ route('packages.index') }}" method="GET" class="sm:space-y-4">
                    <div>
                        <label class="hidden sm:block text-xs font-bold text-slate-700 mb-1">Destinasi / Kata Kunci</label>
                        <div class="flex gap-2 sm:block">
                            <input type="text" name="q" placeholder="Cari tujuan: Harau, Mandeh, Bukittinggi..."
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-brand-600 focus:outline-none">
                            <button type="submit"
                                    class="sm:hidden shrink-0 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-sm transition">
                                Cari
                            </button>
                        </div>
                    </div>
                    <div class="hidden sm:grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Trip</label>
                            <select name="kategori" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                                <option value="semua">Semua Jenis</option>
                                <option value="private-trip">Private Trip</option>
                                <option value="open-trip">Open Trip</option>
                                <option value="group-tour">Group / Corporate</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Durasi</label>
                            <select name="durasi" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                                <option value="semua">Semua Durasi</option>
                                <option value="1h">1 Hari</option>
                                <option value="2h1m">2H1M</option>
                                <option value="3h2m">3H2M</option>
                                <option value="4h3m">4H3M</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit"
                            class="hidden sm:block w-full bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm py-3 rounded-xl shadow-sm transition">
                        Cari Paket Sekarang
                    </button>
                </form>

                <div class="hidden sm:flex mt-4 pt-4 border-t border-slate-100 items-center justify-between text-xs text-slate-600">
                    <span>Butuh custom itinerary?</span>
                    <a href="{{ route('contact') }}" class="font-bold text-brand-700 hover:underline">Hubungi Tim Kami →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Paket Wisata Unggulan -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16">
    <div data-reveal class="flex items-end justify-between gap-4 mb-5 sm:mb-10">
        <div>
            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-brand-700">Pilihan Favorit</span>
            <h2 class="text-lg sm:text-3xl font-extrabold text-slate-900 mt-0.5 sm:mt-1">Paket Wisata Sumatera Barat</h2>
        </div>
        <a href="{{ route('packages.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 shrink-0">
            Lihat Semua →
        </a>
    </div>

    <div data-reveal class="flex md:grid md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-6 overflow-x-auto md:overflow-visible snap-x snap-mandatory scroll-smooth no-scrollbar pb-2 -mx-4 px-4 md:mx-0 md:px-0 [&>*]:w-[78vw] [&>*]:max-w-[300px] [&>*]:shrink-0 [&>*]:snap-start md:[&>*]:w-auto md:[&>*]:max-w-none">
        @foreach($featuredPackages as $package)
            <x-package-card :package="$package" />
        @endforeach
    </div>
</section>

<!-- Rental Mobil Section -->
<section class="bg-white border-y border-slate-200/80 py-8 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-reveal class="flex items-end justify-between gap-4 mb-5 sm:mb-10">
            <div>
                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-brand-700">Armada Terawat &amp; Bersih</span>
                <h2 class="text-lg sm:text-3xl font-extrabold text-slate-900 mt-0.5 sm:mt-1">Rental Mobil Sumatera Barat</h2>
            </div>
            <a href="{{ route('rentals.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 shrink-0">
                Lihat Semua →
            </a>
        </div>

        <div data-reveal class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6 overflow-x-auto sm:overflow-visible snap-x snap-mandatory scroll-smooth no-scrollbar pb-2 -mx-4 px-4 sm:mx-0 sm:px-0 [&>*]:w-[72vw] [&>*]:max-w-[270px] [&>*]:shrink-0 [&>*]:snap-start sm:[&>*]:w-auto sm:[&>*]:max-w-none">
            @foreach($featuredCars as $car)
                <x-car-card :car="$car" />
            @endforeach
        </div>
    </div>
</section>

<!-- Glamping Spotlight -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16">
    <div data-reveal class="flex items-end justify-between gap-4 mb-5 sm:mb-10">
        <div>
            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-brand-700">Staycation Alam</span>
            <h2 class="text-lg sm:text-3xl font-extrabold text-slate-900 mt-0.5 sm:mt-1">Pengalaman Glamping Eksklusif</h2>
        </div>
        <a href="{{ route('glamping.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 shrink-0">
            Eksplorasi →
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
        @foreach($glampings as $glamping)
            <div data-reveal class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm grid grid-cols-1 sm:grid-cols-5">
                <div class="sm:col-span-2 h-36 sm:h-auto bg-gradient-to-br from-emerald-700 to-teal-900">
                    <img src="{{ $glamping['image'] }}" alt="{{ $glamping['name'] }}" onerror="this.style.display='none'" class="w-full h-full object-cover">
                </div>
                <div class="sm:col-span-3 p-3.5 sm:p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] sm:text-xs font-semibold text-brand-700">{{ $glamping['location'] }}</p>
                        <h3 class="text-sm sm:text-lg font-bold text-slate-900 mt-0.5 sm:mt-1">{{ $glamping['name'] }}</h3>
                        <p class="hidden sm:block text-xs text-slate-500 mt-1">Kapasitas: {{ $glamping['capacity'] }}</p>
                        <ul class="hidden sm:block mt-4 space-y-1.5 text-xs text-slate-600">
                            @foreach($glamping['perks'] as $perk)
                                <li>✓ {{ $perk }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="mt-3 sm:mt-5 pt-3 sm:pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="font-extrabold text-sm sm:text-base text-brand-700">{{ $glamping['price'] }} <span class="text-[11px] font-normal text-slate-500 sm:hidden">/malam</span></span>
                        <a href="{{ route('glamping.index') }}" class="text-xs font-bold bg-slate-900 text-white px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg hover:bg-brand-700 transition">Detail<span class="hidden sm:inline">&nbsp;Lokasi</span></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Kenapa Memilih Kami & Testimoni -->
<section class="bg-brand-900 text-white py-8 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-reveal class="text-center max-w-2xl mx-auto mb-5 sm:mb-12">
            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-accent-400">Kepercayaan Pelanggan</span>
            <h2 class="text-lg sm:text-3xl font-extrabold mt-1 sm:mt-2">Kenapa Liburan Bersama MM Rent &amp; Tour?</h2>
        </div>

        <div data-reveal class="grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-6 mb-6 sm:mb-14">
            <div class="bg-white/10 border border-white/10 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex sm:block items-center gap-2.5">
                <p class="text-lg sm:text-2xl sm:mb-2 shrink-0">🧭</p>
                <div>
                    <h3 class="font-bold text-xs sm:text-base sm:mb-1">Itinerary Fleksibel</h3>
                    <p class="hidden sm:block text-xs text-emerald-100/80 leading-relaxed">Jadwal bisa disesuaikan untuk keluarga, anak-anak, maupun rombongan kantor.</p>
                </div>
            </div>
            <div class="bg-white/10 border border-white/10 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex sm:block items-center gap-2.5">
                <p class="text-lg sm:text-2xl sm:mb-2 shrink-0">🚘</p>
                <div>
                    <h3 class="font-bold text-xs sm:text-base sm:mb-1">Armada Tahun Muda</h3>
                    <p class="hidden sm:block text-xs text-emerald-100/80 leading-relaxed">Perawatan rutin, kabin wangi, dan driver lokal ramah yang merangkap guide.</p>
                </div>
            </div>
            <div class="bg-white/10 border border-white/10 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex sm:block items-center gap-2.5">
                <p class="text-lg sm:text-2xl sm:mb-2 shrink-0">📸</p>
                <div>
                    <h3 class="font-bold text-xs sm:text-base sm:mb-1">Gratis Dokumentasi</h3>
                    <p class="hidden sm:block text-xs text-emerald-100/80 leading-relaxed">Momen liburan Anda diabadikan dengan kamera/drone pada paket pilihan.</p>
                </div>
            </div>
            <div class="bg-white/10 border border-white/10 rounded-xl sm:rounded-2xl p-3 sm:p-5 flex sm:block items-center gap-2.5">
                <p class="text-lg sm:text-2xl sm:mb-2 shrink-0">💬</p>
                <div>
                    <h3 class="font-bold text-xs sm:text-base sm:mb-1">Transparan &amp; Jelas</h3>
                    <p class="hidden sm:block text-xs text-emerald-100/80 leading-relaxed">Rincian include &amp; exclude dijelaskan sejak awal tanpa biaya tersembunyi.</p>
                </div>
            </div>
        </div>

        <div data-reveal class="flex md:grid md:grid-cols-3 gap-3.5 sm:gap-6 overflow-x-auto md:overflow-visible snap-x snap-mandatory scroll-smooth no-scrollbar pb-2 -mx-4 px-4 md:mx-0 md:px-0 [&>*]:w-[80vw] [&>*]:max-w-[300px] [&>*]:shrink-0 [&>*]:snap-start md:[&>*]:w-auto md:[&>*]:max-w-none">
            @foreach($testimonials as $testi)
                <div class="bg-white text-slate-800 rounded-2xl p-4 sm:p-6 shadow-md">
                    <div class="text-accent-500 text-xs sm:text-sm mb-2 sm:mb-3">★★★★★</div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-3 sm:mb-4 line-clamp-3 sm:line-clamp-none">“{{ $testi['quote'] }}”</p>
                    <div class="border-t border-slate-100 pt-2.5 sm:pt-3">
                        <p class="font-bold text-xs sm:text-sm text-slate-900">{{ $testi['name'] }}</p>
                        <p class="text-[11px] sm:text-xs text-slate-500 truncate">{{ $testi['origin'] }} • {{ $testi['trip'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Blog Terbaru -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16">
    <div data-reveal class="flex items-end justify-between gap-4 mb-5 sm:mb-10">
        <div>
            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-brand-700">Inspirasi Perjalanan</span>
            <h2 class="text-lg sm:text-3xl font-extrabold text-slate-900 mt-0.5 sm:mt-1">Artikel &amp; Tips Wisata Terbaru</h2>
        </div>
        <a href="{{ route('blog.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 shrink-0">
            Baca Semua →
        </a>
    </div>

    <div data-reveal class="flex md:grid md:grid-cols-3 gap-3.5 sm:gap-6 overflow-x-auto md:overflow-visible snap-x snap-mandatory scroll-smooth no-scrollbar pb-2 -mx-4 px-4 md:mx-0 md:px-0 [&>*]:w-[76vw] [&>*]:max-w-[290px] [&>*]:shrink-0 [&>*]:snap-start md:[&>*]:w-auto md:[&>*]:max-w-none">
        @foreach($latestPosts as $post)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="h-32 sm:h-44 bg-gradient-to-br from-slate-700 to-brand-800">
                    <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" onerror="this.style.display='none'" class="w-full h-full object-cover">
                </div>
                <div class="p-3.5 sm:p-5 flex-1 flex flex-col">
                    <span class="text-[10px] sm:text-[11px] font-bold text-brand-700 uppercase">{{ $post['category'] }} • {{ $post['read_time'] }}</span>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900 mt-1 sm:mt-1.5 mb-2 leading-snug">
                        <a href="{{ route('blog.show', $post['slug']) }}" class="hover:text-brand-700">{{ $post['title'] }}</a>
                    </h3>
                    <p class="hidden sm:block text-xs text-slate-600 line-clamp-2 mb-4">{{ $post['excerpt'] }}</p>
                    <a href="{{ route('blog.show', $post['slug']) }}" class="mt-auto text-xs font-bold text-brand-700 hover:underline">
                        Baca Selengkapnya →
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
