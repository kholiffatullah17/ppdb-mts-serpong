<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $pages = [
            route('home'),
            route('registrasi.index'),
        ];
        $articles = Berita::query()
            ->select(['id', 'updated_at'])
            ->orderBy('id')
            ->get();

        return response()->view('sitemap', compact('pages', 'articles'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /profile',
            '',
            'Sitemap: '.route('sitemap'),
        ]);

        return response($content)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
