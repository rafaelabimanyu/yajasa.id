<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            url('/'),
            url('/kategori'),
            url('/mitra'),
            url('/gabung-mitra'),
            url('/cara-kerja'),
            url('/tentang-kami'),
            url('/bantuan'),
            url('/kontak'),
            url('/pesan'),
        ];

        $categories = Category::query()->active()->get(['slug', 'updated_at']);
        $vendors = Vendor::query()->verified()->get(['slug', 'updated_at']);

        $xml = view('public.sitemap', compact('staticUrls', 'categories', 'vendors'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
