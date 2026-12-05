<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($pages as $page)
        <url>
            <loc>{{ $page }}</loc>
        </url>
    @endforeach
    @foreach ($articles as $article)
        <url>
            <loc>{{ route('berita.show', $article) }}</loc>
            @if ($article->updated_at)
                <lastmod>{{ $article->updated_at->toAtomString() }}</lastmod>
            @endif
        </url>
    @endforeach
</urlset>
