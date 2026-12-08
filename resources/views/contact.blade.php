@extends('layouts.app')

@section('title', 'Hubungi Kami — MM Rent & Tour')

@section('content')
<section class="bg-brand-900 text-white py-6 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 hover:text-white bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-lg mb-3 sm:mb-4 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Beranda</span>
        </a>
        <span class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-accent-400">Kontak &amp; Reservasi</span>
        <h1 class="text-xl sm:text-3xl font-extrabold mt-0.5 sm:mt-1">Hubungi Tim MM Rent &amp; Tour</h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1.5 sm:mt-2 max-w-2xl">Tanya ketersediaan unit mobil, request itinerary custom, atau konsultasi penawaran corporate gathering.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
    <div class="order-2 lg:order-1 lg:col-span-5 space-y-4 sm:space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-3 sm:space-y-4">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Informasi Kantor</h2>
            <div class="space-y-2.5 sm:space-y-3 text-xs sm:text-sm text-slate-600">
                <p><strong class="text-slate-900 block">Alamat Kantor:</strong> {{ $company['address'] }}</p>
                <p>
                    <strong class="text-slate-900 block">WhatsApp / Telepon:</strong>
                    <a href="https://wa.me/{{ $company['whatsapp_number'] }}?text={{ urlencode('Halo MM Rent & Tour, saya ingin konsultasi mengenai paket wisata dan sewa mobil.') }}" target="_blank" class="text-brand-700 font-semibold hover:underline">
                        {{ $company['phone_display'] }} (Chat WhatsApp)
                    </a>
                </p>
                <p><strong class="text-slate-900 block">Email:</strong> {{ $company['email'] }}</p>
                <p><strong class="text-slate-900 block">Jam Operasional:</strong> {{ $company['hours'] }}</p>
            </div>
        </div>
        <div class="hidden sm:flex bg-slate-200 rounded-2xl h-64 items-center justify-center text-slate-600 text-xs font-semibold border border-slate-300">
            📍 Placeholder Embed Google Maps Kantor Anda
        </div>
    </div>

    <div class="order-1 lg:order-2 lg:col-span-7">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-8 shadow-sm">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-1">Formulir Konsultasi Cepat</h2>
            <p class="text-xs text-slate-500 mb-4 sm:mb-6">Data yang Anda isi akan langsung diarahkan menjadi pesan terstruktur ke WhatsApp admin.</p>

            <form action="{{ route('booking.whatsapp') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="customer_name" required placeholder="Nama Anda"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Layanan yang Diminati</label>
                        <select name="service_name" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                            <option value="Custom Paket Wisata Sumbar">Custom Paket Wisata Sumbar</option>
                            <option value="Rental Mobil + Driver">Rental Mobil + Driver</option>
                            <option value="Rental Mobil Lepas Kunci">Rental Mobil Lepas Kunci</option>
                            <option value="Glamping Alam">Glamping Alam</option>
                            <option value="Corporate Gathering">Corporate Gathering</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Rencana</label>
                        <input type="date" name="travel_date" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Peserta</label>
                        <input type="number" name="participants" min="1" value="4"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Detail Pertanyaan / Permintaan Khusus</label>
                    <textarea name="notes" rows="4" placeholder="Tuliskan destinasi yang ingin dikunjungi, pilihan mobil, atau hotel..."
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none"></textarea>
                </div>
                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-bold px-6 py-3.5 rounded-xl text-sm shadow-sm transition">
                    💬 Kirim &amp; Lanjut ke WhatsApp
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
