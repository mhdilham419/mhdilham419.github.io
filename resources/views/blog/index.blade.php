@extends('layouts.app')

@section('title', 'Blog & Panduan Wisata — MM Rent & Tour')

@section('content')
<section class="bg-brand-900 text-white py-6 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 hover:text-white bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-lg mb-3 sm:mb-4 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Beranda</span>
        </a>
        <span class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-accent-400">Inspirasi Liburan</span>
        <h1 class="text-xl sm:text-3xl font-extrabold mt-0.5 sm:mt-1">Blog Wisata &amp; Kuliner</h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1.5 sm:mt-2 max-w-2xl">Tips perjalanan, rekomendasi spot foto terbaik, dan panduan kuliner autentik Sumatera Barat.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
    @foreach($posts as $post)
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
            <div class="h-40 sm:h-48 bg-gradient-to-br from-slate-700 to-brand-800">
                <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" onerror="this.style.display='none'" class="w-full h-full object-cover">
            </div>
            <div class="p-4 sm:p-5 flex-1 flex flex-col">
                <span class="text-[11px] font-bold text-brand-700 uppercase">{{ $post['category'] }} • {{ $post['date'] }}</span>
                <h2 class="font-bold text-base sm:text-lg text-slate-900 mt-1 sm:mt-1.5 mb-2 leading-snug">
                    <a href="{{ route('blog.show', $post['slug']) }}" class="hover:text-brand-700">{{ $post['title'] }}</a>
                </h2>
                <p class="hidden sm:block text-sm text-slate-600 mb-4">{{ $post['excerpt'] }}</p>
                <a href="{{ route('blog.show', $post['slug']) }}" class="mt-auto text-xs font-bold text-brand-700 hover:underline">
                    Baca Selengkapnya →
                </a>
            </div>
        </article>
    @endforeach
</section>
@endsection
