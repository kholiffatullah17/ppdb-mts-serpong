<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Biaya;
use App\Models\Ekstrakurikuler;
use App\Models\PromoBanner;
use App\Models\TenagaPendidik;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index()
    {
        return view('index', [
            'userRegistration' => auth()->user()?->registrasi,
            'tenagaPendidik' => TenagaPendidik::orderBy('id')->get(),
            'beritaBlog' => Berita::with('fotos')->latest()->get(),
            'ekstrakurikuler' => Ekstrakurikuler::orderBy('id')->get(),
            'dataBiaya' => Biaya::orderBy('id')->get(),
            'promoBanner' => PromoBanner::first(),
        ]);
    }

    public function show(Berita $berita): View
    {
        $berita->load('fotos');

        return view('berita.show', [
            'berita' => $berita,
            'kontenHtml' => $this->sanitizeArticleContent($berita->konten),
        ]);
    }

    private function sanitizeArticleContent(?string $content): string
    {
        if ($content === null || trim($content) === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorState = libxml_use_internal_errors(true);

        try {
            $loaded = $document->loadHTML(
                '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="article-content">'
                    .$content.
                    '</div></body></html>'
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorState);
        }

        $container = $loaded ? $document->getElementById('article-content') : null;

        if (! $container) {
            return htmlspecialchars($content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        $this->sanitizeArticleNodes($container);
        $html = '';

        foreach ($container->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return $html;
    }

    private function sanitizeArticleNodes(DOMNode $parent): void
    {
        $allowedTags = [
            'a', 'b', 'blockquote', 'br', 'em', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'hr', 'i', 'li', 'ol', 'p', 'strong', 'table', 'tbody', 'td', 'th',
            'thead', 'tr', 'u', 'ul',
        ];
        $removedTags = ['iframe', 'object', 'script', 'style', 'svg'];

        foreach (iterator_to_array($parent->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, $removedTags, true)) {
                $parent->removeChild($child);
                continue;
            }

            $this->sanitizeArticleNodes($child);

            if (! in_array($tag, $allowedTags, true)) {
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $href = $tag === 'a' ? $child->getAttribute('href') : null;
            foreach (iterator_to_array($child->attributes) as $attribute) {
                $child->removeAttribute($attribute->name);
            }

            if ($href !== null && $this->isSafeArticleLink($href)) {
                $child->setAttribute('href', $href);
            }
        }
    }

    private function isSafeArticleLink(string $href): bool
    {
        $scheme = parse_url(trim($href), PHP_URL_SCHEME);

        return $scheme === null || in_array(strtolower($scheme), ['http', 'https', 'mailto'], true);
    }
}
