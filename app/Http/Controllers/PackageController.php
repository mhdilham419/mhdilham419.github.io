<?php

namespace App\Http\Controllers;

use App\Support\DummyCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('kategori', 'semua');
        $duration = $request->query('durasi', 'semua');
        $search = strtolower(trim((string) $request->query('q', '')));

        $packages = array_filter(DummyCatalog::packages(), function (array $pkg) use ($category, $duration, $search): bool {
            if ($category !== 'semua' && $pkg['category'] !== $category) {
                return false;
            }
            if ($duration !== 'semua' && $pkg['duration_key'] !== $duration) {
                return false;
            }
            if ($search !== '' && !str_contains(strtolower($pkg['title'] . ' ' . $pkg['location']), $search)) {
                return false;
            }
            return true;
        });

        return view('packages.index', [
            'packages' => array_values($packages),
            'activeCategory' => $category,
            'activeDuration' => $duration,
            'searchQuery' => $request->query('q', ''),
        ]);
    }

    public function show(string $slug): View
    {
        $package = DummyCatalog::findPackageBySlug($slug);
        abort_if($package === null, 404);

        return view('packages.show', [
            'package' => $package,
            'relatedPackages' => array_values(array_filter(
                DummyCatalog::packages(),
                fn (array $item): bool => $item['slug'] !== $slug
            )),
        ]);
    }
}
