<!DOCTYPE html>
<html lang="id">

<head>
    <!--====== Required meta tags ======-->
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    @include('partials.seo', [
        'title' => 'MTs Serpong | Madrasah Tsanawiyah dan PPDB',
        'description' => 'Informasi resmi MTs Serpong: profil madrasah, tenaga pendidik, kegiatan, berita, dan pendaftaran peserta didik baru (PPDB).',
        'canonical' => route('home'),
        'image' => asset('assets/images/ppdb/ppdb_mtsserpong.png'),
    ])
    @php
        $schoolSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'School',
            'name' => 'MTs Serpong',
            'url' => route('home'),
            'logo' => asset('assets/images/logo_mtsserpong.svg'),
            'description' => 'Madrasah Tsanawiyah di Serpong yang menyelenggarakan pendidikan dan pendaftaran peserta didik baru.',
            'inLanguage' => 'id-ID',
        ];
    @endphp
    <script type="application/ld+json">
        @json($schoolSchema)
    </script>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/svg" />

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />

    <!--====== Line Icons css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}" />

    <!--====== Tiny Slider css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />

    <!--====== gLightBox css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <style>
        .profile-modal-content {
            max-width: 760px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .profile-modal-content .form-control,
        .profile-modal-content .form-select {
            border-color: var(--gray-4);
            padding: 10px 15px;
        }

        #kontak.contact-section {
            background: #f5f8fc;
            padding: 88px 0;
        }

        #kontak .contact-heading {
            margin: 0 auto 42px;
            max-width: 680px;
            text-align: center;
        }

        #kontak .contact-heading span {
            color: #155bd5;
            font-size: .85rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        #kontak .contact-heading h2 {
            color: #1d2b43;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 700;
            margin: 10px 0 12px;
        }

        #kontak .contact-heading p {
            color: #6b7890;
            margin: 0;
        }

        #kontak .contact-info-card,
        #kontak .contact-map-card {
            background: #fff;
            border: 1px solid #e6ecf4;
            border-radius: 18px;
            box-shadow: 0 14px 40px rgba(34, 55, 85, .07);
            height: 100%;
            overflow: hidden;
        }

        #kontak .contact-info-card {
            padding: 30px;
        }

        #kontak .contact-info-card h3,
        #kontak .contact-map-heading h3 {
            color: #1d2b43;
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        #kontak .contact-info-card .contact-intro,
        #kontak .contact-map-heading p {
            color: #78859a;
            font-size: .94rem;
            margin-bottom: 24px;
        }

        #kontak .contact-detail {
            align-items: flex-start;
            display: flex;
            gap: 15px;
            padding: 18px 0;
        }

        #kontak .contact-detail + .contact-detail {
            border-top: 1px solid #edf1f6;
        }

        #kontak .contact-detail-icon {
            align-items: center;
            background: #edf4ff;
            border-radius: 12px;
            color: #155bd5;
            display: flex;
            flex: 0 0 46px;
            font-size: 19px;
            height: 46px;
            justify-content: center;
        }

        #kontak .contact-detail h4 {
            color: #25344d;
            font-size: .98rem;
            font-weight: 700;
            margin: 2px 0 6px;
        }

        #kontak .contact-detail p,
        #kontak .contact-detail a {
            color: #6b7890;
            display: block;
            font-size: .92rem;
            line-height: 1.65;
            margin: 0;
            text-decoration: none;
        }

        #kontak .contact-detail a:hover {
            color: #155bd5;
        }

        #kontak .contact-map-heading {
            padding: 26px 28px 8px;
        }

        #kontak .contact-map-heading p {
            margin-bottom: 16px;
        }

        #kontak .contact-map-card iframe {
            border: 0;
            display: block;
            height: 390px;
            width: 100%;
        }

        @media (max-width: 767.98px) {
            #kontak.contact-section {
                padding: 62px 0;
            }

            #kontak .contact-heading {
                margin-bottom: 28px;
            }

            #kontak .contact-info-card {
                padding: 24px;
            }

            #kontak .contact-map-card iframe {
                height: 320px;
            }
        }

        #teacherDirectoryModal .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
        }

        #teacherDirectoryModal .teacher-directory-card {
            background: #fff;
            border: 1px solid #e8edf4;
            border-radius: 14px;
            height: 100%;
            padding: 22px;
        }

        #teacherDirectoryModal .teacher-directory-photo {
            height: 86px;
            object-fit: cover;
            width: 86px;
        }
    </style>
</head>

<body>

    <!--====== NAVBAR NINE PART START ======-->

    <section class="navbar-area navbar-nine">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                        <a class="navbar-brand" href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/logo_mtsserpong.svg') }}" alt="Logo MTs Serpong" />
                        </a>
                        <button class="navbar-toggler" type="button" id="mobileSidebarToggle"
                            aria-controls="side-menu-left" aria-expanded="false" aria-label="Buka menu">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarNine">
                            <ul class="navbar-nav me-auto">
                                <li class="nav-item">
                                    <a class="page-scroll active" href="#header">Beranda</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#profil">Profil</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#ekstrakurikuler">Ekstrakurikuler</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#pengajar">Tenaga Pendidik</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#kontak">Contact</a>
                                </li>
                            </ul>
                        </div>

                        <div class="navbar-btn navbar-action-group d-none d-lg-flex">
                           
                            <a class="menu-bar" href="#side-menu-left" aria-label="Buka menu">
                                <i class="lni lni-menu"></i>
                            </a>
                        </div>
                    </nav>
                    <!-- navbar -->
                </div>
            </div>
            <!-- row -->
        </div>
        <!-- container -->
    </section>

    <!--====== NAVBAR NINE PART ENDS ======-->

    <!--====== SIDEBAR PART START ======-->

    <div class="sidebar-left" id="side-menu-left">
        <div class="sidebar-close">
            <a class="close" href="#close"><i class="lni lni-close"></i></a>
        </div>
        <div class="sidebar-content">
            <div class="sidebar-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('assets/images/logo_mtsserpong_dark.svg') }}"
                        alt="Logo MTs Serpong" /></a>
                </div>
            <!-- logo -->
            <div class="sidebar-menu">
                <h5 class="menu-title">Quick Links</h5>
                <ul>
                    <li><a href="#header">Beranda</a></li>
                    @if ($dataBiaya->isNotEmpty())
                        <li>
                            <a href="#biayaModal" data-bs-toggle="modal" data-bs-target="#biayaModal">
                            </i> Rincian Biaya PPDB
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="#syaratModal" data-bs-toggle="modal" data-bs-target="#syaratModal">
                        </i> Syarat pendaftaran
                        </a>
                    </li>
                    <li></i><a href="#ekstrakurikuler">Ekstrakurikuler</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                    @auth
                        <li>
                            <a href="#profileModal" class="js-open-profile">
                                <i class="lni lni-user me-2" aria-hidden="true"></i>Profil Saya
                            </a>
                        </li>
                        @if (auth()->user()->hasAdminAccess())
                            <li>
                                <a href="{{ route('admin.dashboard') }}">
                                    <i class="lni lni-dashboard me-2" aria-hidden="true"></i>Dashboard Admin
                                </a>
                            </li>
                        @endif
                    @endauth
                    <li class="mt-3">
                        @auth
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn primary-btn w-100 sidebar-auth-button">
                                    <i class="lni lni-exit" aria-hidden="true"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn primary-btn w-100 sidebar-auth-button js-open-login">
                                <i class="lni lni-user" aria-hidden="true"></i>
                                <span>Masuk ke Akun</span>
                            </button>
                        @endauth
                    </li>
                </ul>
            </div>
            <!-- menu -->
            <div class="sidebar-social align-items-center justify-content-center">
                <h5 class="social-title">Follow Us On</h5>
                <ul>
                    <li>
                        <a href="https://www.instagram.com/mtsserpong_tangsel?utm_source=ig_web_button_share_sheet&psln=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer">
                            <i class="lni lni-instagram"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/@mtsserpong" target="_blank" rel="noopener noreferrer">
                            <i class="lni lni-youtube"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- sidebar social -->
        </div>
        <!-- content -->
    </div>
    <div class="overlay-left"></div>

    <!--====== SIDEBAR PART ENDS ======-->

    @if (session('success'))
        <div class="container pt-3">
            <div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>
        </div>
    @endif

    <!-- Start header Area -->
    <section id="header" class="header-area header-eight">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="header-content">
                        <h1>Mewujudkan Generasi Cerdas Beriman, Bertaqwa, dan Berakhlakul Karimah.</h1>
                        <p>
                            Komitmen MTs. Serpong dalam mencetak generasi yang seimbang antara kecerdasan intelektual,
                            kekuatan spiritual, dan keluhuran moral sebagai fondasi masa depan bangsa.
                        </p>
                        <div class="button intro-button-group">
                            <a href="{{ route('registrasi.index') }}" class="btn primary-btn">Daftar PPDB</a>
                            <a href="https://www.youtube.com/watch?v=QvDY8pdF9hk"
                                class="glightbox video-button" aria-label="Tonton video profil MTs Serpong">
                                <span class="video-play-icon" aria-hidden="true">
                                    <i class="lni lni-play"></i>
                                </span>
                                <span class="text">Tonton Video Profil</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="header-image">
                        <img src="{{ asset('assets/images/header/mtsserponghero.png') }}" alt="Gedung MTs Serpong" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End header Area -->

    <!--====== ABOUT FIVE PART START ======-->

    <section class="about-area about-five">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="about-image-five">
                        <svg class="shape" width="106" height="134" viewBox="0 0 106 134" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="1.66654" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="132" r="1.66667" fill="#DADADA" />
                        </svg>
                        <img src="{{ asset('assets/images/about/about.jpg') }}" alt="Profil MTs Serpong" />
                    </div>
                </div>
                <div id="profil" class="col-lg-6 col-12">
                    <div class="about-five-content">
                        <h6 class="small-title text-lg">PROFIL</h6>
                        <h2 class="main-title fw-bold">Tentang Mts Serpong</h2>
                        <div class="about-five-tab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-who-tab" data-bs-toggle="tab"
                                        data-bs-target="#nav-who" type="button" role="tab"
                                        aria-controls="nav-who" aria-selected="true">Profil</button>
                                    <button class="nav-link" id="nav-vision-tab" data-bs-toggle="tab"
                                        data-bs-target="#nav-vision" type="button" role="tab"
                                        aria-controls="nav-vision" aria-selected="false">Visi</button>
                                    <button class="nav-link" id="nav-misi-tab" data-bs-toggle="tab"
                                        data-bs-target="#nav-misi" type="button" role="tab"
                                        aria-controls="nav-misi" aria-selected="false">Misi</button>
                                </div>
                            </nav>
                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-who" role="tabpanel"
                                    aria-labelledby="nav-misi-tab">
                                    <p>Madrasah Tsanawiyah (MTs.) Serpong telah mengabdikan diri dalam dunia pendidikan
                                        kurang lebih 40 Tahun, selama kurun waktu itu telah banyak hasil dan prestasi
                                        yang telah diraih, bukan hanya dari sisi akademik namun non akademik terutama
                                        dalam ikut serta mendidik perilaku anak bangsa yang berlandaskan kepada akhlakul
                                        karimah, dan berwawasan Qur'aniyah, Sistem Pendidikan Pada Madrasah Tsanawiyah
                                        Serpong, bukan hanya mengedepankan ilmu-ilmu duniawi yang dapat dijadikan bekal
                                        dan modal dalam memenuhi kebutuhan kehidupan duniawi, tapi juga ilmuu-ilmu yang
                                        berkaitan dengan kepentingan kehidupan ukhrowi,
                                        Keseimbangan dua dimensi tadi akan mengarahkan dan menuntun Siswa-siswi MTs
                                        kepada kecerdasan intelektual yang di dasari
                                        dengan keimanan dan ketaqwaan kepada Allah SWT. </p>
                                </div>
                                <div class="tab-pane fade" id="nav-vision" role="tabpanel"
                                    aria-labelledby="nav-vision-tab">
                                    <p>Mewujudkan sumber daya manusia yang berkualitas tinggi dalam keimanan dan
                                        ketaqwaan, mengusai daya ilmu pengetahuan dan teknologi serta
                                        mampu mengaktualisasikannya dalam masyarakat.</p>
                                </div>
                                <div class="tab-pane fade" id="nav-misi" role="tabpanel"
                                    aria-labelledby="nav-misi-tab">
                                    <ol class="list-group list-group-numbered list-group-flush bg-transparent">
                                        <li class="list-group-item bg-transparent border-light mb-2">
                                            Menyiapkan generasi masa depan yang menguasai ilmu pengetahuan dan teknologi
                                            mempunyai daya juang tinggi, kreatif, inovatif, dan menjadikan iman dan
                                            taqwa sebagai landasannya.
                                        </li>
                                        <li class="list-group-item bg-transparent border-light">
                                            Meningkatkan pengetahuan dan kemampuan profesional tenaga kependidikan
                                            sesuai perkembangan dunia pendidikan.
                                        </li>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- container -->
    </section>

    <!--====== ABOUT FIVE PART ENDS ======-->


    <!-- ===== EKSTRAKURIKULER AREA START ===== -->
    <section id="ekstrakurikuler" class="services-area services-eight">
        <!--====== Start Section Title Five ======-->
        <div class="section-title-five">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content">
                            <h6>Kegiatan Siswa</h6>
                            <h2 class="fw-bold">Ekstrakurikuler</h2>
                            <p>
                                Mengembangkan minat, bakat, kedisiplinan, dan kreativitas siswa MTs Serpong melalui
                                berbagai pilihan kegiatan ekstrakurikuler unggulan.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- row -->
            </div>
            <!-- container -->
        </div>
        <!--====== End Section Title Five ======-->

        <div class="container">
            <div class="row">
                @forelse ($ekstrakurikuler as $kegiatan)
                    <div class="col-lg-4 col-md-6">
                        <div class="single-services">
                            <div class="service-icon">
                                <i class="{{ $kegiatan->ikon }}"></i>
                            </div>
                            <div class="service-content">
                                <h4>{{ $kegiatan->nama }}</h4>
                                <p>{{ $kegiatan->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Informasi ekstrakurikuler akan segera tersedia.</p>
                    </div>
                @endforelse
            </div>
            <!-- row -->
        </div>
        <!-- container -->
    </section>
    <!-- ===== EKSTRAKURIKULER AREA END ===== -->



    <!-- Start Tenaga Pendidik / Guru Area -->
    <section id="pengajar" class="pricing-area pricing-fourteen">
        <!--====== Start Section Title Five ======-->
        <div class="section-title-five">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content">
                            <h6>Tenaga Pendidik</h6>
                            <h2 class="fw-bold">Guru & Staff Pengajar</h2>
                            <p>
                                Didedikasikan oleh tenaga pendidik yang profesional, berpengalaman, dan berintegritas
                                tinggi dalam membimbing siswa-siswi MTs Serpong.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- row -->
            </div>
            <!-- container -->
        </div>
        <!--====== End Section Title Five ======-->

        <div class="container">
            <div class="row justify-content-center">
                @forelse ($tenagaPendidik->take(5) as $pendidik)
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="pricing-style-fourteen middle text-center">
                            <div class="teacher-image-wrapper mb-4">
                                <img src="{{ $pendidik->foto ? asset('storage/'.$pendidik->foto) : asset('assets/images/blog/b6.jpg') }}"
                                    alt="{{ $pendidik->nama }}"
                                    class="img-fluid rounded-circle shadow-sm teacher-img" />
                            </div>
                            <div class="table-head p-0">
                                <h4 class="fw-bold mt-3 mb-1">{{ $pendidik->nama }}</h4>
                                <p class="text-muted text-small">{{ $pendidik->jabatan }}</p>
                            </div>
                            @if ($pendidik->deskripsi)
                                <div class="table-content mt-3">
                                    <p class="text-muted">{{ $pendidik->deskripsi }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Data tenaga pendidik belum tersedia.</p>
                    </div>
                @endforelse
            </div>
            @if ($tenagaPendidik->count() > 5)
                <div class="text-center mt-3">
                    <button type="button" class="btn primary-btn" data-bs-toggle="modal"
                        data-bs-target="#teacherDirectoryModal">
                        Lihat Semua Tenaga Pendidik
                        <span class="badge bg-light text-success ms-2">{{ $tenagaPendidik->count() }}</span>
                    </button>
                </div>
            @endif
            <!-- row -->
        </div>
        <!-- container -->
    </section>
    <!--/ End Tenaga Pendidik Area -->

    @if ($tenagaPendidik->count() > 5)
        <div class="modal fade" id="teacherDirectoryModal" tabindex="-1"
            aria-labelledby="teacherDirectoryModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header px-4 py-3">
                        <div>
                            <h2 class="modal-title h4 fw-bold mb-1" id="teacherDirectoryModalTitle">Tenaga Pendidik</h2>
                            <p class="text-muted small mb-0">{{ $tenagaPendidik->count() }} guru dan staf pengajar MTs Serpong</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            @foreach ($tenagaPendidik as $pendidik)
                                <div class="col-md-6 col-lg-4">
                                    <article class="teacher-directory-card">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <img class="teacher-directory-photo rounded-circle"
                                                src="{{ $pendidik->foto ? asset('storage/'.$pendidik->foto) : asset('assets/images/blog/b6.jpg') }}"
                                                alt="{{ $pendidik->nama }}" loading="lazy">
                                            <div>
                                                <h3 class="h6 fw-bold mb-1">{{ $pendidik->nama }}</h3>
                                                <p class="text-success small mb-0">{{ $pendidik->jabatan }}</p>
                                            </div>
                                        </div>
                                        @if ($pendidik->deskripsi)
                                            <p class="text-muted small mb-0">{{ $pendidik->deskripsi }}</p>
                                        @endif
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif



    <!-- Start Cta Area -->
    <section id="call-action" class="call-action">
        <div class="container">
            <div class="cta-panel">
                <div class="cta-copy">
                    <span class="cta-eyebrow">PPDB MTs Serpong | Tahun Ajaran 2026/2027</span>
                    <h2>Bersama MTs Serpong, tumbuh menjadi generasi berilmu dan berakhlak.</h2>
                    <p>
                        Penerimaan Peserta Didik Baru telah dibuka. Wujudkan masa depan putra-putri Anda melalui
                        pendidikan yang memadukan ilmu pengetahuan dengan nilai-nilai keislaman.
                    </p>
                </div>
                <div class="cta-actions">
                    <a href="{{ route('registrasi.index') }}" class="cta-primary">
                        <span>Daftar PPDB Sekarang</span>
                        <i class="lni lni-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#profil" class="cta-secondary">
                        Kenali MTs Serpong
                        <i class="lni lni-chevron-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- End Cta Area -->



    <!-- Start Latest News Area -->
    <!-- Start Latest News Area -->
    <div id="berita" class="latest-news-area section">
        <!--====== Start Section Title Five ======-->
        <div class="section-title-five">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content">
                            <h6>Informasi Terbaru</h6>
                            <h2 class="fw-bold">Berita & Kegiatan Madrasah</h2>
                            <p>
                                Dapatkan kabar dan informasi terbaru seputar kegiatan, prestasi, serta agenda akademik
                                di MTs Serpong.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- row -->
            </div>
            <!-- container -->
        </div>
        <!--====== End Section Title Five ======-->

        <div class="container">
            <div class="row">
                @forelse ($beritaBlog as $berita)
                    @php
                        $thumbnail = $berita->gambar ?: $berita->fotos->first()?->path;
                    @endphp
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="single-news">
                            <div class="image">
                                <a href="{{ route('berita.show', $berita) }}">
                                    <img class="thumb"
                                        src="{{ $thumbnail ? asset('storage/'.$thumbnail) : asset('assets/images/blog/'.(($loop->index % 3) + 1).'.jpg') }}"
                                        alt="{{ $berita->judul }}" />
                                </a>
                                <div class="meta-details">
                                    <span>{{ $berita->kategori }}</span>
                                </div>
                            </div>
                            <div class="content-body">
                                <h4 class="title">
                                    <a href="{{ route('berita.show', $berita) }}">{{ $berita->judul }}</a>
                                </h4>
                                <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($berita->konten ?? '')), 160) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        
                    </div>
                @endforelse
            </div>
            <!-- row -->
        </div>
        <!-- container -->
    </div>
    <!-- End Latest News Area -->
    <!-- End Latest News Area -->


    <!-- ========================= contact-section start ========================= -->
    <!-- ========================= KONTAK SECTION START ========================= -->
    <section id="kontak" class="contact-section">
        <div class="container">
            <div class="contact-heading section-title-five">
                <h6>Kontak</h6>
                <h2>Hubungi MTs Serpong</h2>
                <p>Silakan hubungi kami atau kunjungi madrasah pada jam operasional berikut.</p>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="contact-info-card">
                        <h3>Informasi Madrasah</h3>
                        <p class="contact-intro">Kami siap membantu menjawab pertanyaan Anda.</p>

                        <div class="contact-detail">
                            <div class="contact-detail-icon" aria-hidden="true">
                                <i class="lni lni-phone"></i>
                            </div>
                            <div>
                                <h4>Telepon & Email</h4>
                                <a href="tel:+622112345678">(021) 1234-5678</a>
                                <a href="mailto:info@mts-serpong.sch.id">info@mts-serpong.sch.id</a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon" aria-hidden="true">
                                <i class="lni lni-map-marker"></i>
                            </div>
                            <div>
                                <h4>Alamat Madrasah</h4>
                                <p>Jl. Serpong No. 123, Kecamatan Serpong</p>
                                <p>Kota Tangerang Selatan, Banten</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon" aria-hidden="true">
                                <i class="lni lni-alarm-clock"></i>
                            </div>
                            <div>
                                <h4>Jam Operasional</h4>
                                <p>Senin - Jumat: 07.00 - 15.00 WIB</p>
                                <p>Sabtu: 07.00 - 12.00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="contact-map-card">
                        <div class="contact-map-heading">
                            <h3>Lokasi Kami</h3>
                            <p>Temukan lokasi MTs Serpong pada peta berikut.</p>
                        </div>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d361.7266064462683!2d106.6636231312904!3d-6.32408372574608!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e4c2bab500dd%3A0x76de74f170ce7873!2sMMG7%2B9F4%2C%20Jl.%20Cendana%20IV%2C%20Serpong%2C%20Kec.%20Serpong%2C%20Kota%20Tangerang%20Selatan%2C%20Banten%2015310!5e0!3m2!1sid!2sid!4v1794849407134!5m2!1sid!2sid"
                            title="Peta lokasi MTs Serpong" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= KONTAK SECTION END ========================= -->
    <!-- ========================= contact-section end ========================= -->


    <!-- Start Footer Area -->
    <footer class="footer-area footer-eleven">
        <!-- Start Footer Top -->
        <div class="footer-top">
            <div class="container">
                <div class="inner-content">
                    <div class="row">
                        <!-- Col 1: Tentang Sekolah & Copyright -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="footer-widget f-about">
                                <div class="logo">
                                    <a href="{{ route('home') }}">
                                        <h3 class="text-success fw-bold">MTs Serpong</h3>
                                    </a>
                                </div>
                                <p>
                                    Mencetak generasi yang seimbang antara kecerdasan intelektual, kekuatan spiritual,
                                    dan keluhuran moral sebagai fondasi masa depan bangsa.
                                </p>
                                <p class="copyright-text">
                                    <span>© 2026 MTs Serpong.</span> Hak Cipta Dilindungi Undang-Undang.
                                </p>
                            </div>
                        </div>

                        <!-- Col 2: Navigasi Cepat -->
                        <div class="col-lg-2 col-md-6 col-12">
                            <div class="footer-widget f-link">
                                <h5>Navigasi</h5>
                                <ul>
                                    <li><a href="#header">Beranda</a></li>
                                    <li><a href="#profil">Profil Sekolah</a></li>
                                    <li><a href="#ekstrakurikuler">Ekstrakurikuler</a></li>
                                    <li><a href="#pengajar">Pengajar</a></li>
                                    <li><a href="#berita">Berita & Kegiatan</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Col 3: Informasi PPDB & Kontak -->
                        <div class="col-lg-2 col-md-6 col-12">
                            <div class="footer-widget f-link">
                                <h5>Informasi</h5>
                                <ul>
                                    <li><a href="{{ route('registrasi.index') }}">Pendaftaran PPDB</a></li>
                                    <li><a href="#profil">Profil Madrasah</a></li>
                                    <li><a href="#kontak">Hubungi Kami</a></li>
                                    <li><a href="{{ route('login') }}">Login</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Col 4: Langganan Buletin Sekolah -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="footer-widget newsletter">
                                <h5>Buletin Sekolah</h5>
                                <p>Lihat informasi pendaftaran peserta didik baru MTs Serpong.</p>
                                <a href="{{ route('registrasi.index') }}" class="btn primary-btn">Daftar PPDB</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ End Footer Top -->
    </footer>
    <!--/ End Footer Area -->
    <!--/ End Footer Area -->

    <a href="#" class="scroll-top btn-hover">
        <i class="lni lni-chevron-up"></i>
    </a>

    <!--====== POPUP BANNER PROMO / PPDB START ======-->
    @if ($promoBanner)
    <div id="promoModal" class="promo-modal-overlay">
        <div class="promo-modal-content">
            <!-- Tombol Silang untuk Menutup -->
            <button class="promo-close-btn" id="closePromoBtn">&times;</button>

            <!-- Link Gambar Mengarah ke Pendaftaran -->
            <a href="{{ route('registrasi.index') }}">
                <img src="{{ $promoBanner->image_url }}" alt="{{ $promoBanner->alt_text }}"
                    class="promo-img" />
            </a>
        </div>
    </div>
    <!--====== POPUP BANNER PROMO / PPDB END ======-->
    @endif

    <!--====== LOGIN MODAL START ======-->
    <div id="loginModal" class="login-modal-overlay">
        <div class="login-modal-content">
            <!-- Tombol Close Modal -->
            <button type="button" class="login-close-btn" id="closeLoginBtn" aria-label="Tutup">&times;</button>

            <div class="p-4">
                <div id="loginFormPanel">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-success">Login PPDB</h3>
                        <p class="text-muted text-small">Masuk ke akun pendaftaran MTs Serpong</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST" id="loginForm">
                        @csrf
                        <input type="hidden" name="auth_login" value="1">
                        <div class="mb-3 text-start">
                            <label for="loginUser" class="form-label fw-semibold">NISN *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="lni lni-user"></i></span>
                                <input type="text" name="nisn" class="form-control" id="loginUser"
                                    value="{{ old('nisn') }}" placeholder="Masukkan NISN" required autocomplete="username" />
                            </div>
                            @error('nisn')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Password -->
                        <div class="mb-3 text-start">
                            <label for="loginPassword" class="form-label fw-semibold">Kata Sandi *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="lni lni-lock"></i></span>
                                <input type="password" name="password" class="form-control" id="loginPassword"
                                    placeholder="Masukkan kata sandi" required autocomplete="current-password" />
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Lupa Password & Remember Me -->
                        <div class="d-flex justify-content-between align-items-center mb-4 text-small">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">Ingat Saya</label>
                            </div>
                            <button type="button" id="showForgotPassword"
                                class="btn btn-link text-success fw-semibold p-0 text-decoration-none">
                                Lupa Sandi?
                            </button>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit" class="btn primary-btn w-100 py-2">Masuk SEKARANG</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-small mb-0">Belum mendaftar? <a href="{{ route('registrasi.index') }}"
                                class="text-success fw-bold">Daftar PPDB</a></p>
                    </div>
                </div>

                <div id="forgotPasswordPanel" class="d-none">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-success">Lupa Kata Sandi?</h3>
                        <p class="text-muted text-small mb-0">
                            Kami akan mengirim tautan untuk membuat kata sandi baru ke email akun Anda.
                        </p>
                    </div>

                    @if (session('status') && !auth()->check())
                        <div class="alert alert-success small" role="status">
                            Tautan reset kata sandi telah dikirim jika email tersebut terdaftar. Silakan periksa kotak masuk Anda.
                        </div>
                    @endif

                    <form action="{{ route('password.email') }}" method="POST" id="forgotPasswordForm">
                        @csrf
                        <div class="mb-3 text-start">
                            <label for="forgotPasswordEmail" class="form-label fw-semibold">Email terdaftar</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="lni lni-envelope"></i></span>
                                <input type="email" name="email" class="form-control" id="forgotPasswordEmail"
                                    value="{{ old('email') }}" placeholder="nama@email.com" required
                                    autocomplete="email">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1" role="alert">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Jika akun belum memiliki email, silakan hubungi admin madrasah.</div>
                        </div>
                        <button type="submit" class="btn primary-btn w-100 py-2">Kirim Tautan Reset</button>
                    </form>

                    <button type="button" id="backToLogin" class="btn btn-link text-success fw-semibold w-100 mt-3">
                        <i class="lni lni-arrow-left me-1" aria-hidden="true"></i>Kembali ke login
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--====== LOGIN MODAL END ======-->

    @auth
        <!--====== PROFILE MODAL START ======-->
        <div id="profileModal" class="login-modal-overlay" role="dialog" aria-modal="true"
            aria-labelledby="profileModalTitle">
            <div class="login-modal-content profile-modal-content">
                <button type="button" class="login-close-btn" id="closeProfileBtn" aria-label="Tutup">&times;</button>
                <div class="p-4">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-success" id="profileModalTitle">Profil Saya</h3>
                        <p class="text-muted text-small mb-0">Lihat dan perbarui data akun Anda</p>
                    </div>

                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success" role="status">Profil berhasil diperbarui.</div>
                    @endif

                    @php($currentUser = auth()->user())
                    <form action="{{ route('user.profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="profileName" class="form-label fw-semibold">Nama lengkap</label>
                                <input id="profileName" name="name" type="text" class="form-control"
                                    value="{{ old('name', $currentUser->name) }}" required maxlength="255">
                                @error('name', 'profile')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="profileEmail" class="form-label fw-semibold">Email</label>
                                <input id="profileEmail" name="email" type="email" class="form-control"
                                    value="{{ old('email', $currentUser->email) }}" required maxlength="255">
                                @error('email', 'profile')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="profileNisn" class="form-label fw-semibold">NISN</label>
                                @if ($currentUser->hasAdminAccess())
                                    <input id="profileNisn" type="text" class="form-control"
                                        value="{{ $currentUser->nisn }}" readonly>
                                @else
                                    <input id="profileNisn" name="nisn" type="text" class="form-control"
                                        value="{{ old('nisn', $currentUser->nisn) }}" @required($userRegistration) maxlength="255">
                                    @error('nisn', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            
                            @if ($userRegistration)
                                <div class="col-md-6">
                                    <label for="profileBirthPlace" class="form-label fw-semibold">Tempat lahir</label>
                                    <input id="profileBirthPlace" name="tempat_lahir" type="text" class="form-control"
                                        value="{{ old('tempat_lahir', $userRegistration->tempat_lahir) }}" required maxlength="255">
                                    @error('tempat_lahir', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profileBirthDate" class="form-label fw-semibold">Tanggal lahir</label>
                                    <input id="profileBirthDate" name="tanggal_lahir" type="date" class="form-control"
                                        value="{{ old('tanggal_lahir', $userRegistration->tanggal_lahir) }}" required>
                                    @error('tanggal_lahir', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profileGender" class="form-label fw-semibold">Jenis kelamin</label>
                                    <select id="profileGender" name="jenis_kelamin" class="form-select" required>
                                        <option value="Laki-laki" @selected(old('jenis_kelamin', $userRegistration->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                                        <option value="Perempuan" @selected(old('jenis_kelamin', $userRegistration->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profileSchool" class="form-label fw-semibold">Sekolah asal</label>
                                    <input id="profileSchool" name="sekolah_asal" type="text" class="form-control"
                                        value="{{ old('sekolah_asal', $userRegistration->sekolah_asal) }}" required maxlength="255">
                                    @error('sekolah_asal', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profileParent" class="form-label fw-semibold">Nama orang tua</label>
                                    <input id="profileParent" name="nama_ortu" type="text" class="form-control"
                                        value="{{ old('nama_ortu', $userRegistration->nama_ortu) }}" required maxlength="255">
                                    @error('nama_ortu', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profileWhatsapp" class="form-label fw-semibold">Nomor WhatsApp</label>
                                    <input id="profileWhatsapp" name="whatsapp" type="text" class="form-control"
                                        value="{{ old('whatsapp', $userRegistration->whatsapp) }}" required maxlength="255">
                                    @error('whatsapp', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profileParentJob" class="form-label fw-semibold">Pekerjaan orang tua</label>
                                    <input id="profileParentJob" name="pekerjaan_ortu" type="text" class="form-control"
                                        value="{{ old('pekerjaan_ortu', $userRegistration->pekerjaan_ortu) }}" maxlength="255">
                                    @error('pekerjaan_ortu', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="profileAddress" class="form-label fw-semibold">Alamat</label>
                                    <textarea id="profileAddress" name="alamat" class="form-control" rows="3" required>{{ old('alamat', $userRegistration->alamat) }}</textarea>
                                    @error('alamat', 'profile')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Status pendaftaran</label>
                                    <input type="text" class="form-control" value="{{ $userRegistration->status }}" readonly>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-outline-secondary" id="cancelProfileBtn">Tutup</button>
                            <button type="submit" class="btn primary-btn">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--====== PROFILE MODAL END ======-->
    @endauth

    @if ($dataBiaya->isNotEmpty())
    <!--====== MODAL BIAYA PENDAFTARAN START ======-->
    <div class="modal fade" id="biayaModal" tabindex="-1" aria-labelledby="biayaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
        
        <!-- Header Modal -->
        <div class="modal-header bg-success text-white border-0 py-3">
            <h5 class="modal-title fw-bold text-white" id="biayaModalLabel">
            <i class="lni lni-coin me-2"></i>BIAYA ADMINISTRASI PPDB
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Body Modal -->
        <div class="modal-body p-4">
            
            @foreach ($dataBiaya->where('kategori', 'formulir') as $biaya)
            <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-2 mb-3 border-start border-4 border-warning">
                <span class="fw-bold text-dark">{{ $biaya->nama }}</span>
                <span class="fw-bold text-success fs-5">Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</span>
            </div>
            @endforeach

            @if ($dataBiaya->where('kategori', 'administrasi')->isNotEmpty())
            <!-- Tabel Administrasi Keuangan -->
            <h6 class="fw-bold text-success mb-2">Administrasi Keuangan :</h6>
            <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-success">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th>Rincian Pembayaran</th>
                    <th class="text-end" style="width: 170px;">Nominal</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($dataBiaya->where('kategori', 'administrasi') as $biaya)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $biaya->nama }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr class="table-warning">
                    <th colspan="2" class="text-end fw-bold fs-6">Total Administrasi Keuangan</th>
                    <th class="text-end fw-bold fs-6 text-dark">Rp {{ number_format($dataBiaya->where('kategori', 'administrasi')->sum('nominal'), 0, ',', '.') }}</th>
                </tr>
                </tfoot>
            </table>
            </div>
            @endif

            <!-- Catatan & Biaya Seragam -->
            @if ($dataBiaya->where('kategori', 'seragam')->isNotEmpty())
            <div class="alert alert-info mt-3 mb-3 py-2 px-3">
            <small class="d-block fst-italic text-dark">
                <strong>Catatan:</strong> Biaya di atas belum termasuk seragam madrasah.
            </small>
            @foreach ($dataBiaya->where('kategori', 'seragam') as $biaya)
            <div class="d-flex justify-content-between align-items-center mt-1">
                <span class="fw-bold text-dark">{{ $biaya->nama }}</span>
                <span class="fw-bold text-primary">Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</span>
            </div>
            @endforeach
            </div>
            @endif

            <!-- Informasi Rekening Pembayaran -->
            <div class="p-3 rounded-2 text-center" style="background-color: #f1f8f5; border: 1px dashed #198754;">
            <p class="mb-1 text-muted small">Pembayaran dapat ditransfer melalui rekening resmi:</p>
            <h6 class="fw-bold text-success mb-0">
                Bank Syariah Indonesia (BSI) : <span class="text-dark user-select-all">736886567</span>
            </h6>
            <small class="fw-semibold text-secondary">a.n. PENDIDIKAN ISLAM SERPONG</small>
            </div>

        </div>

        <!-- Footer Modal -->
        <div class="modal-footer bg-light border-0">
            <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
            <a href="{{ route('registrasi.index') }}" class="btn primary-btn btn-sm px-4">
            <i class="lni lni-pencil-alt me-1"></i> Daftar Sekarang
            </a>
        </div>

        </div>
    </div>
    </div>
    <!--====== MODAL BIAYA PENDAFTARAN END ======-->
    @endif

    <!--====== MODAL SYARAT PENDAFTARAN START ======-->
<div class="modal fade" id="syaratModal" tabindex="-1" aria-labelledby="syaratModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
      
      <!-- Header Modal -->
      <div class="modal-header bg-success text-white border-0 py-3">
        <h5 class="modal-title fw-bold text-white" id="syaratModalLabel">
          <i class="lni lni-list me-2"></i>SYARAT PENDAFTARAN PPDB
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body Modal -->
      <div class="modal-body p-4">
        <p class="text-muted mb-3">
          Calon peserta didik baru MTs Serpong wajib melengkapi berkas persyaratan administrasi berikut:
        </p>

        <ul class="list-group list-group-flush border rounded-2">
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
              <span class="fw-bold text-success me-2">1.</span>
              <span class="fw-semibold text-dark">Fotocopy Surat Keterangan Lulus SD/MI</span>
            </div>
            <span class="badge bg-warning text-dark rounded-pill">2 Lembar (Menyusul)</span>
          </li>
          
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
              <span class="fw-bold text-success me-2">2.</span>
              <span class="fw-semibold text-dark">Fotocopy Ijazah SD/MI</span>
            </div>
            <span class="badge bg-warning text-dark rounded-pill">2 Lembar (Menyusul)</span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
              <span class="fw-bold text-success me-2">3.</span>
              <span class="fw-semibold text-dark">Fotocopy Kartu NISN / No. NISN</span>
            </div>
            <span class="badge bg-success rounded-pill">2 Lembar</span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
              <span class="fw-bold text-success me-2">4.</span>
              <span class="fw-semibold text-dark">Fotocopy Kartu Keluarga (KK)</span>
            </div>
            <span class="badge bg-success rounded-pill">2 Lembar</span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
              <span class="fw-bold text-success me-2">5.</span>
              <span class="fw-semibold text-dark">Fotocopy Akte Kelahiran</span>
            </div>
            <span class="badge bg-success rounded-pill">2 Lembar</span>
          </li>

          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
              <span class="fw-bold text-success me-2">6.</span>
              <span class="fw-semibold text-dark">Pas Foto Berwarna 3 cm x 4 cm</span>
            </div>
            <span class="badge bg-success rounded-pill">2 Lembar</span>
          </li>
        </ul>

        <div class="alert alert-light border mt-3 mb-0 py-2 px-3">
          <small class="text-muted">
            <i class="lni lni-information me-1 text-success"></i>
            Berkas fisik diserahkan ke panitia PPDB MTs Serpong setelah melakukan pengisian formulir pendaftaran online.
          </small>
        </div>
      </div>

      <!-- Footer Modal -->
      <div class="modal-footer bg-light border-0">
        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
        <a href="{{ route('registrasi.index') }}" class="btn primary-btn btn-sm px-4">
          <i class="lni lni-pencil-alt me-1"></i> Daftar Sekarang
      </div>

    </div>
  </div>
</div>
<!--====== MODAL SYARAT PENDAFTARAN END ======-->

    <!--====== js ======-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let promoModal = document.getElementById("promoModal");
            let closePromoBtn = document.getElementById("closePromoBtn");

            if (promoModal && closePromoBtn) {
                // Tampilkan modal
                setTimeout(function() {
                    promoModal.classList.add("show");
                }, 500);

                // Tombol close
                closePromoBtn.addEventListener("click", function() {
                    promoModal.classList.remove("show");
                });

                // Klik area luar
                promoModal.addEventListener("click", function(e) {
                    if (e.target === promoModal) {
                        promoModal.classList.remove("show");
                    }
                });
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            let openLoginButtons = document.querySelectorAll(".js-open-login");
            let closeLoginBtn = document.getElementById("closeLoginBtn");
            let loginModal = document.getElementById("loginModal");
            let loginFormPanel = document.getElementById("loginFormPanel");
            let forgotPasswordPanel = document.getElementById("forgotPasswordPanel");
            let showForgotPasswordButton = document.getElementById("showForgotPassword");
            let backToLoginButton = document.getElementById("backToLogin");
            let openProfileButtons = document.querySelectorAll(".js-open-profile");
            let profileModal = document.getElementById("profileModal");
            let closeProfileBtn = document.getElementById("closeProfileBtn");
            let cancelProfileBtn = document.getElementById("cancelProfileBtn");
            let sidebarLeft = document.querySelector(".sidebar-left");
            let overlayLeft = document.querySelector(".overlay-left");
            let sidebarToggles = document.querySelectorAll("#mobileSidebarToggle, .navbar-nine .menu-bar");

            function closeSidebar() {
                if (sidebarLeft && overlayLeft) {
                    sidebarLeft.classList.remove("open");
                    overlayLeft.classList.remove("open");
                    sidebarToggles.forEach(function(toggle) {
                        toggle.setAttribute("aria-expanded", "false");
                    });
                }
            }

            function showLoginPanel() {
                loginFormPanel.classList.remove("d-none");
                forgotPasswordPanel.classList.add("d-none");
            }

            function showForgotPasswordPanel() {
                loginFormPanel.classList.add("d-none");
                forgotPasswordPanel.classList.remove("d-none");
                document.getElementById("forgotPasswordEmail").focus();
            }

            openLoginButtons.forEach(function(openLoginBtn) {
                openLoginBtn.addEventListener("click", function() {
                    closeSidebar();
                    showLoginPanel();

                    if (loginModal) {
                        loginModal.classList.add("show");
                    }
                });
            });

            if (showForgotPasswordButton) {
                showForgotPasswordButton.addEventListener("click", showForgotPasswordPanel);
            }

            if (backToLoginButton) {
                backToLoginButton.addEventListener("click", showLoginPanel);
            }

            @if (old('auth_login') || (session('status') && !auth()->check()) || $errors->has('email'))
                if (loginModal) {
                    loginModal.classList.add("show");
                }
            @endif

            @if ((session('status') && !auth()->check()) || $errors->has('email'))
                showForgotPasswordPanel();
            @endif

            if (closeLoginBtn && loginModal) {
                closeLoginBtn.addEventListener("click", function() {
                    loginModal.classList.remove("show");
                });
            }

            openProfileButtons.forEach(function(openProfileBtn) {
                openProfileBtn.addEventListener("click", function(event) {
                    event.preventDefault();
                    closeSidebar();

                    if (profileModal) {
                        profileModal.classList.add("show");
                    }
                });
            });

            function closeProfileModal() {
                if (profileModal) {
                    profileModal.classList.remove("show");
                }
            }

            [closeProfileBtn, cancelProfileBtn].forEach(function(button) {
                if (button) {
                    button.addEventListener("click", closeProfileModal);
                }
            });

            if (profileModal) {
                profileModal.addEventListener("click", function(event) {
                    if (event.target === profileModal) {
                        closeProfileModal();
                    }
                });
            }

            @if ($errors->profile->any() || session('status') === 'profile-updated')
                if (profileModal) {
                    profileModal.classList.add("show");
                }
            @endif

            // Tutup modal jika user mengklik area gelap di luar modal
            if (loginModal) {
                loginModal.addEventListener("click", function(e) {
                    if (e.target === loginModal) {
                        loginModal.classList.remove("show");
                    }
                });
            }
        });
    </script>

    <script>
        // ==== left sidebar toggle
        let sidebarLeft = document.querySelector(".sidebar-left");
        let overlayLeft = document.querySelector(".overlay-left");
        let sidebarClose = document.querySelector(".sidebar-close .close");
        let mobileSidebarToggle = document.getElementById("mobileSidebarToggle");
        let desktopSidebarToggle = document.querySelector(".navbar-nine .menu-bar");
        let sidebarToggles = [mobileSidebarToggle, desktopSidebarToggle].filter(Boolean);

        function setSidebarOpen(isOpen) {
            sidebarLeft.classList.toggle("open", isOpen);
            overlayLeft.classList.toggle("open", isOpen);
            sidebarToggles.forEach(function(toggle) {
                toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
            });
        }

        sidebarToggles.forEach(function(toggle) {
            toggle.addEventListener("click", function(event) {
                event.preventDefault();
                setSidebarOpen(true);
            });
        });

        overlayLeft.addEventListener("click", function() {
            setSidebarOpen(false);
        });
        sidebarClose.addEventListener("click", function(event) {
            event.preventDefault();
            setSidebarOpen(false);
        });
        sidebarLeft.querySelectorAll(".sidebar-menu a[href^='#']").forEach(function(link) {
            link.addEventListener("click", function() {
                setSidebarOpen(false);
            });
        });

        //========= glightbox
        GLightbox({
            'href': 'https://www.youtube.com/watch?v=QvDY8pdF9hk',
            'type': 'video',
            'source': 'youtube', //vimeo, youtube or local
            'width': 900,
            'autoplayVideos': true,
        });
    </script>
</body>

</html>
