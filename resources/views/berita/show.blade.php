<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = $berita->judul.' | Berita MTs Serpong';
        $seoDescription = \Illuminate\Support\Str::limit(
            \Illuminate\Support\Str::squish(strip_tags($berita->konten ?? '')),
            160
        );
        if ($seoDescription === '') {
            $seoDescription = 'Baca berita dan informasi terbaru dari MTs Serpong.';
        }
        $seoImage = $berita->gambar
            ? asset('storage/'.$berita->gambar)
            : asset('assets/images/ppdb/ppdb_mtsserpong.png');
        $seoCanonical = route('berita.show', $berita);
        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $berita->judul,
            'description' => $seoDescription,
            'image' => [$seoImage],
            'datePublished' => $berita->created_at?->toAtomString(),
            'dateModified' => $berita->updated_at?->toAtomString(),
            'author' => [
                '@type' => 'Organization',
                'name' => 'MTs Serpong',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'MTs Serpong',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('assets/images/logo_mtsserpong.svg'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $seoCanonical,
            ],
            'inLanguage' => 'id-ID',
        ];
    @endphp
    @include('partials.seo', [
        'title' => $seoTitle,
        'description' => $seoDescription,
        'canonical' => $seoCanonical,
        'image' => $seoImage,
        'type' => 'article',
    ])
    <meta property="article:published_time" content="{{ $berita->created_at?->toAtomString() }}">
    <meta property="article:modified_time" content="{{ $berita->updated_at?->toAtomString() }}">
    <meta property="article:section" content="{{ $berita->kategori }}">
    <script type="application/ld+json">
        @json($articleSchema)
    </script>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/svg">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        body {
            background: #f4f7fb;
            color: #233047;
        }

        .article-nav {
            background: #fff;
            border-bottom: 1px solid #e8edf4;
        }

        .article-brand {
            color: #155bd5;
            font-weight: 700;
            letter-spacing: .02em;
        }

        .article-shell {
            max-width: 960px;
        }

        .article-card {
            overflow: hidden;
            background: #fff;
            border: 1px solid #e8edf4;
            border-radius: 20px;
            box-shadow: 0 16px 48px rgba(31, 45, 61, .08);
        }

        .article-cover {
            display: block;
            width: 100%;
            max-height: 520px;
            object-fit: cover;
        }

        .article-content {
            color: #43516a;
            font-size: 1.08rem;
            line-height: 1.85;
            overflow-wrap: anywhere;
        }

        .article-content h1,
        .article-content h2,
        .article-content h3,
        .article-content h4 {
            color: #1d2b43;
            font-weight: 700;
            line-height: 1.35;
            margin: 1.6em 0 .65em;
        }

        .article-content h1 {
            font-size: 2rem;
        }

        .article-content h3 {
            font-size: 1.45rem;
        }

        .article-content p {
            margin-bottom: 1.15rem;
        }

        .article-content blockquote {
            border-left: 4px solid #155bd5;
            color: #596a84;
            margin: 1.5rem 0;
            padding: .5rem 1rem;
        }

        .article-content img,
        .gallery-photo {
            border-radius: 12px;
            max-width: 100%;
        }

        .gallery-photo {
            aspect-ratio: 4 / 3;
            object-fit: cover;
            transition: transform .2s ease;
            width: 100%;
        }

        .gallery-link:hover .gallery-photo {
            transform: translateY(-3px);
        }

        @media (max-width: 575px) {
            .article-card {
                border-radius: 14px;
            }

            .article-heading {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <header class="article-nav py-3">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="article-brand text-decoration-none">MTs SERPONG</a>
            <a href="{{ route('home') }}#berita" class="btn btn-outline-primary btn-sm">
                <i class="lni lni-arrow-left me-1" aria-hidden="true"></i>Kembali ke berita
            </a>
        </div>
    </header>

    <main class="container article-shell py-4 py-lg-5">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('home') }}#berita">Berita</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $berita->kategori }}</li>
            </ol>
        </nav>

        <article class="article-card">
            @if ($berita->gambar)
                <img class="article-cover" src="{{ asset('storage/'.$berita->gambar) }}" alt="{{ $berita->judul }}">
            @endif

            <div class="p-4 p-md-5">
                <span class="badge rounded-pill bg-light text-primary px-3 py-2 mb-3">
                    {{ $berita->kategori }}
                </span>
                <h1 class="article-heading fw-bold mb-3">{{ $berita->judul }}</h1>
                <p class="text-muted border-bottom pb-4 mb-4">
                    <i class="lni lni-calendar me-1" aria-hidden="true"></i>
                    {{ $berita->created_at?->format('d M Y') }}
                </p>

                <div class="article-content">{!! $kontenHtml !!}</div>

                @if ($berita->fotos->isNotEmpty())
                    <section class="mt-5 pt-4 border-top" aria-labelledby="galleryTitle">
                        <h2 id="galleryTitle" class="h4 fw-bold mb-3">Galeri Foto</h2>
                        <div class="row g-3">
                            @foreach ($berita->fotos as $foto)
                                <div class="col-6 col-md-4">
                                    <a class="gallery-link d-block" href="{{ asset('storage/'.$foto->path) }}"
                                        target="_blank" rel="noopener noreferrer">
                                        <img class="gallery-photo" src="{{ asset('storage/'.$foto->path) }}"
                                            alt="Foto {{ $berita->judul }} {{ $loop->iteration }}" loading="lazy">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </article>
    </main>
</body>

</html>
