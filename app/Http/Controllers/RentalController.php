<?php

namespace App\Http\Controllers;

use App\Support\DummyCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('tipe', 'semua');

        $cars = array_filter(DummyCatalog::cars(), function (array $car) use ($type): bool {
            return $type === 'semua' || $car['type'] === $type;
        });

        return view('rentals.index', [
            'cars' => array_values($cars),
            'activeType' => $type,
        ]);
    }
}
