@props(['package'])

@php
    $company = \App\Support\DummyCatalog::company();
    $waPackageText = urlencode("Halo {$company['name']}, saya tertarik dengan paket wisata *{$package['title']}* ({$package['duration']} - {$package['price_label']}). Mohon info ketersediaan dan detail pemesanannya.");
@endphp

<article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition duration-300 flex flex-col">
    <div class="relative h-36 sm:h-52 bg-gradient-to-br from-brand-700 to-teal-900 overflow-hidden">
        <img src="{{ $package['image'] }}"
             alt="{{ $package['title'] }}"
             onerror="this.style.display='none'"
             class="w-full h-full object-cover transition duration-500 hover:scale-105">
        <div class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 flex items-center gap-1.5 sm:gap-2">
            <span class="bg-white/95 text-brand-900 text-[11px] sm:text-xs font-bold px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full shadow-sm">
                {{ $package['duration'] }}
            </span>
            @if(!empty($package['badge']))
                <span class="hidden sm:inline-block bg-accent-500 text-slate-950 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                    {{ $package['badge'] }}
                </span>
            @endif
        </div>
        <div class="absolute bottom-2.5 right-2.5 sm:bottom-3 sm:right-3 bg-slate-900/75 text-white text-[11px] sm:text-xs font-semibold px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-lg backdrop-blur-sm">
            ★ {{ $package['rating'] }} <span class="hidden sm:inline">({{ $package['reviews_count'] }})</span>
        </div>
    </div>

    <div class="p-3.5 sm:p-5 flex-1 flex flex-col">
        <p class="text-[11px] sm:text-xs font-semibold text-brand-700 mb-1 truncate"><span class="hidden sm:inline">{{ $package['category_label'] }} • </span>{{ $package['location'] }}</p>
        <h3 class="text-sm sm:text-lg font-bold text-slate-900 leading-snug mb-2">
            <a href="{{ route('packages.show', $package['slug']) }}" class="hover:text-brand-700 transition">
                {{ $package['title'] }}
            </a>
        </h3>
        <p class="hidden sm:block text-sm text-slate-600 line-clamp-2 mb-4">{{ $package['summary'] }}</p>

        <div class="hidden sm:flex flex-wrap gap-1.5 mb-5">
            @foreach(array_slice($package['highlights'], 0, 3) as $item)
                <span class="text-[11px] bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md font-medium">✓ {{ $item }}</span>
            @endforeach
        </div>

        <div class="mt-auto pt-3 sm:pt-4 border-t border-slate-100 flex items-center justify-between gap-2 sm:gap-3">
            <div>
                <span class="hidden sm:block text-[11px] text-slate-500">Mulai dari</span>
                <span class="text-sm sm:text-lg font-extrabold text-brand-700">{{ $package['price_label'] }}</span>
                <span class="hidden sm:inline text-xs text-slate-500">{{ $package['unit'] }}</span>
                <span class="block sm:hidden text-[10px] text-slate-500">/pax</span>
            </div>
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <a href="https://wa.me/{{ $company['whatsapp_number'] }}?text={{ $waPackageText }}"
                   target="_blank"
                   aria-label="Chat WhatsApp {{ $package['title'] }}"
                   class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-2.5 py-2 sm:px-3 sm:py-2.5 rounded-xl transition">
                    💬 <span class="hidden sm:inline ml-1">WA</span>
                </a>
                <a href="{{ route('packages.show', $package['slug']) }}"
                   class="inline-flex items-center justify-center bg-slate-900 hover:bg-brand-700 text-white text-xs font-bold px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-xl transition">
                    Detail<span class="hidden sm:inline">&nbsp;Paket</span>
                </a>
            </div>
        </div>
    </div>
</article>
