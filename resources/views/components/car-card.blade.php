@props(['car'])

@php
    $company = \App\Support\DummyCatalog::company();
    $waText = urlencode("Halo {$company['name']}, saya ingin menanyakan ketersediaan sewa mobil {$car['name']}.");
@endphp

<article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition duration-300 flex flex-col">
    <div class="relative h-32 sm:h-44 bg-gradient-to-br from-slate-700 to-slate-900 overflow-hidden">
        <img src="{{ $car['image'] }}"
             alt="{{ $car['name'] }}"
             onerror="this.style.display='none'"
             class="w-full h-full object-cover">
        <span class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 bg-white/95 text-slate-900 text-[11px] sm:text-xs font-bold px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full">
            {{ $car['type_label'] }}
        </span>
    </div>

    <div class="p-3.5 sm:p-5 flex-1 flex flex-col">
        <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-0.5 sm:mb-1">{{ $car['name'] }}</h3>
        <p class="text-[11px] sm:text-xs text-slate-500 mb-3">{{ $car['seats'] }}<span class="hidden sm:inline"> • {{ $car['transmission'] }}</span></p>

        <ul class="hidden sm:block space-y-1 text-xs text-slate-600 mb-4">
            @foreach($car['features'] as $feature)
                <li>✓ {{ $feature }}</li>
            @endforeach
        </ul>

        <div class="mt-auto pt-3 sm:pt-4 border-t border-slate-100 space-y-2 sm:space-y-3">
            <div class="flex items-center justify-between text-xs">
                <span class="text-slate-500">Driver + BBM</span>
                <span class="font-extrabold text-brand-700 text-sm">{{ $car['price_driver'] }}/hari</span>
            </div>
            <div class="hidden sm:flex items-center justify-between text-xs">
                <span class="text-slate-500">Lepas Kunci</span>
                <span class="font-semibold text-slate-700">{{ $car['price_self'] }}</span>
            </div>
            <a href="https://wa.me/{{ $company['whatsapp_number'] }}?text={{ $waText }}"
               target="_blank"
               class="block text-center bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold py-2 sm:py-2.5 rounded-xl transition">
                <span class="sm:hidden">Pesan Unit</span>
                <span class="hidden sm:inline">Cek Ketersediaan Unit</span>
            </a>
        </div>
    </div>
</article>
