<!DOCTYPE html>
<html lang="id">

<head>
    <!--====== Required meta tags ======-->
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!--====== Title ======-->
    <title>MTS SERPONG</title>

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
                    <li>
                        <a href="#biayaModal" data-bs-toggle="modal" data-bs-target="#biayaModal">
                        </i> Rincian Biaya PPDB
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
                <!-- Tari -->
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-music"></i>
                        </div>
                        <div class="service-content">
                            <h4>Seni Tari</h4>
                            <p>
                                Wadah ekspresi dan kreativitas siswa dalam melestarikan seni tari tradisional maupun
                                kreasi, serta melatih keluwesan, rasa percaya diri, dan kecintaan terhadap budaya
                                bangsa.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- 1. Futsal -->
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-basketball"></i>
                        </div>
                        <div class="service-content">
                            <h4>Futsal</h4>
                            <p>
                                Wadah pembinaan bakat olahraga futsal untuk melatih fisik, stamina, strategi permainan,
                                serta menjunjung tinggi sportivitas dan kerja sama tim.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-shield"></i>
                        </div>
                        <div class="service-content">
                            <h4>Pencak Silat</h4>
                            <p>
                                Wadah pembinaan seni bela diri tradisional untuk melatih ketangkasan, pembentukan mental
                                yang tangguh, kedisiplinan, serta pertahanan diri yang berlandaskan akhlak mulia.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- 2. Marching Band -->
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-bullhorn"></i>
                        </div>
                        <div class="service-content">
                            <h4>Marching Band</h4>
                            <p>
                                Mengasah kemampuan musik, ritme, dan kekompakan baris-berbaris bernada untuk menampilkan
                                pertunjukan yang harmonis dan memukau.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 3. Pramuka -->
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-flag"></i>
                        </div>
                        <div class="service-content">
                            <h4>Pramuka</h4>
                            <p>
                                Membentuk karakter siswa yang mandiri, disiplin, berjiwa kepemimpinan, berakhlak mulia,
                                serta memiliki kepedulian tinggi terhadap sesama.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4. Paskibra -->
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-user"></i>
                        </div>
                        <div class="service-content">
                            <h4>Paskibra</h4>
                            <p>
                                Melatih ketahanan fisik, kedisiplinan tinggi, dan tata cara baris-berbaris presisi untuk
                                tugas pengibaran bendera serta pembentukan jiwa nasionalisme.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 5. Marawis & Hadroh -->
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-music"></i>
                        </div>
                        <div class="service-content">
                            <h4>Marawis & Hadroh</h4>
                            <p>
                                Seni musik tepuk Islami khas yang memadukan ritme perkusi dan lantunan shalawat untuk
                                melestarikan kebudayaan Islam di lingkungan madrasah.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 6. Hadroh -->
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="service-icon">
                            <i class="lni lni-mic"></i>
                        </div>
                        <div class="service-content">
                            <h4>Hadroh</h4>
                            <p>
                                Kegiatan seni rebana Islami untuk meningkatkan kecintaan siswa kepada Nabi Muhammad SAW
                                melalui syiar lantunan shalawat dan seni musik tradisional.
                            </p>
                        </div>
                    </div>
                </div>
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
                @forelse ($tenagaPendidik as $pendidik)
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
            <!-- row -->
        </div>
        <!-- container -->
    </section>
    <!--/ End Tenaga Pendidik Area -->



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
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="single-news">
                            <div class="image">
                                <a href="#berita">
                                    <img class="thumb"
                                        src="{{ $berita->gambar ? asset('storage/'.$berita->gambar) : asset('assets/images/blog/'.(($loop->index % 3) + 1).'.jpg') }}"
                                        alt="{{ $berita->judul }}" />
                                </a>
                                <div class="meta-details">
                                    <span>{{ $berita->kategori }}</span>
                                </div>
                            </div>
                            <div class="content-body">
                                <h4 class="title">
                                    <a href="#berita">{{ $berita->judul }}</a>
                                </h4>
                                <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($berita->konten ?? '')), 160) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada berita atau kegiatan.</p>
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
            <div class="row">
                <!-- Informasi Kontak (Kiri) -->
                <div class="col-xl-4">
                    <div class="contact-item-wrapper">
                        <div class="row">
                            <!-- Telepon / WA -->
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-phone"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Kontak & Telepon</h4>
                                        <p>(021) 1234-5678</p>
                                        <p>info@mts-serpong.sch.id</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat Sekolah -->
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-map-marker"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Alamat Madrasah</h4>
                                        <p>Jl. Serpong No. 123, Kecamatan Serpong</p>
                                        <p>Kota Tangerang Selatan, Banten</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Jam Operasional -->
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-alarm-clock"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Jam Operasional</h4>
                                        <p>Senin - Jumat: 07.00 - 15.00 WIB</p>
                                        <p>Sabtu: 07.00 - 12.00 WIB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Pesan & Pertanyaan (Kanan) -->
                <div class="col-xl-8">
                    <div class="contact-form-wrapper">
                        <div class="row">
                            <div class="col-xl-10 col-lg-8 mx-auto">
                                <div class="section-title text-center">
                                    <span>Hubungi Kami</span>
                                    <h2 class="fw-bold mt-2">Kirim Pesan atau Pertanyaan</h2>
                                    <p>
                                        Silakan isi formulir di bawah ini untuk mendapatkan informasi lebih lengkap
                                        terkait pendaftaran PPDB atau informasi seputar MTs Serpong.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <form action="mailto:info@mts-serpong.sch.id" method="POST" enctype="text/plain"
                            class="contact-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="name" id="name" placeholder="Nama Lengkap"
                                        required />
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" id="email" placeholder="Alamat Email"
                                        required />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="phone" id="phone"
                                        placeholder="Nomor WhatsApp / HP" required />
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="subject" id="subject"
                                        placeholder="Subjek / Keperluan" required />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <textarea name="message" id="message" placeholder="Tuliskan pesan atau pertanyaan Anda di sini..." rows="5"
                                        required></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="button text-center rounded-buttons">
                                        <button type="submit" class="btn primary-btn rounded-full">
                                            <i class="lni lni-telegram-original me-1"></i> Kirim Pesan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= KONTAK SECTION END ========================= -->
    <!-- ========================= contact-section end ========================= -->

    <!-- ========================= map-section end ========================= -->
    <section class="map-section map-style-9">
        <div class="map-container">
            <object style="border:0; height: 500px; width: 100%;"
                data="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d361.7266064462683!2d106.6636231312904!3d-6.32408372574608!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e4c2bab500dd%3A0x76de74f170ce7873!2sMMG7%2B9F4%2C%20Jl.%20Cendana%20IV%2C%20Serpong%2C%20Kec.%20Serpong%2C%20Kota%20Tangerang%20Selatan%2C%20Banten%2015310!5e0!3m2!1sid!2sid!4v1794849407134!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></object>
        </div>
        </div>
    </section>
    <!-- ========================= map-section end ========================= -->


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
    <div id="promoModal" class="promo-modal-overlay">
        <div class="promo-modal-content">
            <!-- Tombol Silang untuk Menutup -->
            <button class="promo-close-btn" id="closePromoBtn">&times;</button>

            <!-- Link Gambar Mengarah ke Pendaftaran -->
            <a href="{{ route('registrasi.index') }}">
                <img src="{{ asset('assets/images/ppdb/ppdb_mtsserpong.png') }}" alt="Pendaftaran PPDB MTs Serpong"
                    class="promo-img" />
            </a>
        </div>
    </div>
    <!--====== POPUP BANNER PROMO / PPDB END ======-->

    <!--====== LOGIN MODAL START ======-->
    <div id="loginModal" class="login-modal-overlay">
        <div class="login-modal-content">
            <!-- Tombol Close Modal -->
            <button type="button" class="login-close-btn" id="closeLoginBtn">&times;</button>

            <div class="p-4">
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
                        <a href="{{ route('password.request') }}" class="text-success fw-semibold">Lupa Sandi?</a>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="btn primary-btn w-100 py-2">Masuk SEKARANG</button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-small mb-0">Belum mendaftar? <a href="{{ route('registrasi.index') }}"
                            class="text-success fw-bold">Daftar PPDB</a></p>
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
            
            <!-- Biaya Formulir -->
            <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-2 mb-3 border-start border-4 border-warning">
            <span class="fw-bold text-dark">Formulir Pendaftaran</span>
            <span class="fw-bold text-success fs-5">Rp. 100.000,-</span>
            </div>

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
                <tr>
                    <td class="text-center">1</td>
                    <td>IPP Juli 2027</td>
                    <td class="text-end fw-semibold">Rp. 250.000</td>
                </tr>
                <tr>
                    <td class="text-center">2</td>
                    <td>Ulangan Semester 1</td>
                    <td class="text-end fw-semibold">Rp. 500.000</td>
                </tr>
                <tr>
                    <td class="text-center">3</td>
                    <td>Iuran OSIS &amp; Kegiatan Murid 1 Tahun</td>
                    <td class="text-end fw-semibold">Rp. 250.000</td>
                </tr>
                <tr>
                    <td class="text-center">4</td>
                    <td>Pengelolaan Sarana Madrasah</td>
                    <td class="text-end fw-semibold">Rp. 1.000.000</td>
                </tr>
                </tbody>
                <tfoot>
                <tr class="table-warning">
                    <th colspan="2" class="text-end fw-bold fs-6">Total Administrasi Keuangan</th>
                    <th class="text-end fw-bold fs-6 text-dark">Rp. 2.000.000</th>
                </tr>
                </tfoot>
            </table>
            </div>

            <!-- Catatan & Biaya Seragam -->
            <div class="alert alert-info mt-3 mb-3 py-2 px-3">
            <small class="d-block fst-italic text-dark">
                <strong>Catatan:</strong> Biaya di atas belum termasuk seragam madrasah.
            </small>
            <div class="d-flex justify-content-between align-items-center mt-1">
                <span class="fw-bold text-dark">Biaya Seragam Untuk Putra &amp; Putri</span>
                <span class="fw-bold text-primary">Rp. 1.110.000</span>
            </div>
            </div>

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
            } else {
                console.error("Element ID promoModal atau closePromoBtn tidak ditemukan!");
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            let openLoginButtons = document.querySelectorAll(".js-open-login");
            let closeLoginBtn = document.getElementById("closeLoginBtn");
            let loginModal = document.getElementById("loginModal");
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

            openLoginButtons.forEach(function(openLoginBtn) {
                openLoginBtn.addEventListener("click", function() {
                    closeSidebar();

                    if (loginModal) {
                        loginModal.classList.add("show");
                    }
                });
            });

            @if (old('auth_login'))
                if (loginModal) {
                    loginModal.classList.add("show");
                }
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
