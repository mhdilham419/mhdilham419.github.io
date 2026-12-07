@extends('layouts.app')

@section('title', $post['title'] . ' — Blog MM Rent & Tour')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-brand-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('blog.index') }}" class="hover:text-brand-700">Blog</a>
        <span>/</span>
        <span class="text-slate-800 font-semibold">{{ $post['category'] }}</span>
    </nav>

    <span class="text-xs font-bold uppercase text-brand-700">{{ $post['category'] }} • {{ $post['date'] }} • {{ $post['read_time'] }}</span>
    <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-2 mb-6 leading-tight">{{ $post['title'] }}</h1>

    <div class="h-72 sm:h-96 rounded-2xl overflow-hidden bg-gradient-to-br from-slate-700 to-brand-800 mb-8">
        <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" onerror="this.style.display='none'" class="w-full h-full object-cover">
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-4 text-slate-700 leading-relaxed">
        @foreach($post['content'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>

    <div class="mt-8 bg-brand-900 text-white rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h3 class="font-extrabold text-lg">Siap merencanakan liburan ke Sumatera Barat?</h3>
            <p class="text-xs text-emerald-100 mt-1">Konsultasikan itinerary dan ketersediaan armada bersama tim kami.</p>
        </div>
        <a href="{{ route('packages.index') }}" class="bg-accent-500 hover:bg-accent-400 text-slate-950 font-bold text-xs px-5 py-3 rounded-xl whitespace-nowrap transition">
            Lihat Paket Wisata
        </a>
    </div>
</article>
@endsection
