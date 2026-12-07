<?php

namespace App\Http\Controllers;

use App\Support\DummyCatalog;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'featuredPackages' => array_slice(DummyCatalog::packages(), 0, 3),
            'featuredCars' => array_slice(DummyCatalog::cars(), 0, 4),
            'glampings' => DummyCatalog::glampings(),
            'testimonials' => DummyCatalog::testimonials(),
            'latestPosts' => array_slice(DummyCatalog::posts(), 0, 3),
        ]);
    }

    public function glamping(): View
    {
        return view('glamping.index', [
            'glampings' => DummyCatalog::glampings(),
        ]);
    }

    public function contact(): View
    {
        return view('contact', [
            'company' => DummyCatalog::company(),
        ]);
    }
}
