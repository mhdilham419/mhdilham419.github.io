<?php

namespace App\Http\Controllers;

use App\Support\DummyCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function redirectToWhatsApp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:120'],
            'customer_name' => ['required', 'string', 'max:80'],
            'travel_date' => ['required', 'date'],
            'participants' => ['nullable', 'integer', 'min:1', 'max:100'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $company = DummyCatalog::company();
        $lines = [
            "Halo *{$company['name']}*, saya ingin memesan layanan berikut:",
            "• Layanan: {$validated['service_name']}",
            "• Nama: {$validated['customer_name']}",
            "• Tanggal: {$validated['travel_date']}",
        ];

        if (!empty($validated['participants'])) {
            $lines[] = "• Jumlah Peserta: {$validated['participants']} orang";
        }
        if (!empty($validated['notes'])) {
            $lines[] = "• Catatan: {$validated['notes']}";
        }

        $message = urlencode(implode("\n", $lines));

        return redirect()->away("https://wa.me/{$company['whatsapp_number']}?text={$message}");
    }
}
