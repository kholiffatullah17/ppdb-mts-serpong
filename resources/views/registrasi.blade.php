<!DOCTYPE html>
<html lang="id">

<head>
    <!--====== Required meta tags ======-->
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    @include('partials.seo', [
        'title' => 'Pendaftaran PPDB Online MTs Serpong',
        'description' => 'Daftar sebagai calon peserta didik baru MTs Serpong secara online. Isi formulir PPDB dan lengkapi data calon siswa serta orang tua.',
        'canonical' => route('registrasi.index'),
        'image' => asset('assets/images/ppdb/ppdb_mtsserpong.png'),
    ])
    @php
        $registrationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => 'Pendaftaran PPDB Online MTs Serpong',
            'url' => route('registrasi.index'),
            'description' => 'Formulir pendaftaran peserta didik baru MTs Serpong.',
            'inLanguage' => 'id-ID',
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'MTs Serpong',
                'url' => route('home'),
            ],
        ];
    @endphp
    <script type="application/ld+json">
        @json($registrationSchema)
    </script>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/svg" />

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />

    <!--====== Line Icons css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}" />

    <!--====== Style css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <style>
        body {
            background: #f5f8f6;
        }

        #registration-page {
            padding: 64px 0;
        }

        #registration-page .contact-form-wrapper {
            padding: clamp(24px, 5vw, 48px);
            border: 0;
            border-radius: 20px;
            box-shadow: 0 16px 48px rgba(24, 70, 48, 0.09);
        }

        #registration-page .section-title {
            max-width: 680px;
            margin: 0 auto 36px;
        }

        #registration-page .section-title span {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #e8f5ed;
            color: #21834e;
            font-size: 13px;
        }

        #registration-page .section-title h2 {
            color: #183b2b;
        }

        #registration-page .section-title p,
        #registration-page .form-text {
            color: #68766e;
        }

        #registration-page .registration-section-title {
            margin: 0 0 20px;
            color: #21834e;
            font-size: 17px;
            font-weight: 700;
        }

        #registration-page .registration-field {
            margin-bottom: 20px;
        }

        #registration-page .registration-field label {
            display: block;
            margin-bottom: 8px;
            color: #31483b;
            font-size: 14px;
        }

        #registration-page .registration-field input,
        #registration-page .registration-field select,
        #registration-page .registration-field textarea {
            width: 100%;
            min-height: 50px;
            margin: 0;
            padding: 12px 15px;
            border: 1px solid #dce5df;
            border-radius: 10px;
            background-color: #fff;
            color: #263a2f;
            font: inherit;
            box-shadow: none;
        }

        #registration-page .registration-field textarea {
            min-height: 110px;
            resize: vertical;
        }

        #registration-page .registration-field input:focus,
        #registration-page .registration-field select:focus,
        #registration-page .registration-field textarea:focus {
            border-color: #35a365;
            outline: 0;
            box-shadow: 0 0 0 3px rgba(53, 163, 101, 0.12);
        }

        #registration-page .registration-divider {
            margin: 12px 0 28px;
            border-color: #e8eeea;
            opacity: 1;
        }

        #registration-page .registration-submit {
            min-height: 52px;
            border-radius: 10px;
        }

        @media (max-width: 767px) {
            #registration-page {
                padding: 32px 0;
            }
        }

        .registration-navbar-actions {
            display: flex;
            align-items: center;
            margin-left: auto;
        }

        .registration-home-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 42px;
            padding: 0 18px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 9px;
            color: #fff;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .registration-home-button i {
            font-size: 17px;
        }

        .registration-home-button:hover,
        .registration-home-button:focus-visible {
            border-color: rgba(255, 255, 255, 0.7);
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

    <!--====== NAVBAR PART START ======-->
    <section class="navbar-area navbar-nine">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                        <a class="navbar-brand" href="{{ route('home') }}">
                            <h1 class="text-white h3 mb-0">MTs Serpong</h1>
                        </a>
                        <div class="registration-navbar-actions">
                            <a class="btn primary-btn registration-home-button" href="{{ route('home') }}">
                                <i class="lni lni-home" aria-hidden="true"></i>
                                <span>Beranda</span>
                            </a>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!--====== NAVBAR PART ENDS ======-->

    <!--====== REGISTER / PPDB SECTION START ======-->
    <section class="contact-section style-register-page" id="registration-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="contact-form-wrapper shadow-lg">

                        <div class="section-title text-center">
                            <span>PPDB Online</span>
                            <h2 class="fw-bold mt-3">Formulir Pendaftaran Siswa Baru</h2>
                            <p>Lengkapi data calon siswa dan buat akun untuk masuk menggunakan NISN dan password.</p>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('registrasi.store') }}" method="POST" class="contact-form mt-4">
                            @csrf

                            <h5 class="registration-section-title"><i class="lni lni-user me-2"></i>Data Calon Siswa</h5>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="nama_lengkap">Nama Lengkap Siswa *</label>
                                        <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap" autocomplete="name" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="nisn">NISN *</label>
                                        <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" placeholder="Nomor Induk Siswa Nasional" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="tempat_lahir">Tempat Lahir *</label>
                                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota/Kabupaten lahir" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="tanggal_lahir">Tanggal Lahir *</label>
                                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="jenis_kelamin">Jenis Kelamin *</label>
                                        <select name="jenis_kelamin" id="jenis_kelamin" required>
                                            <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                                            <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="sekolah_asal">Sekolah Asal (SD/MI) *</label>
                                        <input type="text" name="sekolah_asal" id="sekolah_asal" value="{{ old('sekolah_asal') }}" placeholder="Nama SD / MI asal" required />
                                    </div>
                                </div>
                            </div>

                            <hr class="registration-divider" />

                            <h5 class="registration-section-title"><i class="lni lni-users me-2"></i>Data Orang Tua / Wali</h5>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="nama_ortu">Nama Orang Tua / Wali *</label>
                                        <input type="text" name="nama_ortu" id="nama_ortu" value="{{ old('nama_ortu') }}" placeholder="Nama lengkap Ayah/Ibu/Wali" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="whatsapp">Nomor WhatsApp / HP *</label>
                                        <input type="tel" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}" placeholder="Contoh: 081234567890" autocomplete="tel" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="email">Email untuk Login *</label>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="pekerjaan_ortu">Pekerjaan Orang Tua / Wali</label>
                                        <input type="text" name="pekerjaan_ortu" id="pekerjaan_ortu" value="{{ old('pekerjaan_ortu') }}" placeholder="Contoh: Wiraswasta" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="password">Password *</label>
                                        <input type="password" name="password" id="password" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required />
                                        <small class="form-text">Gunakan password ini untuk masuk ke akun.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="registration-field">
                                        <label for="password_confirmation">Konfirmasi Password *</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" minlength="8" required />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="registration-field">
                                        <label for="alamat">Alamat Lengkap *</label>
                                        <textarea name="alamat" id="alamat" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" rows="3" required>{{ old('alamat') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-12 text-center">
                                    <div class="button rounded-buttons">
                                        <button type="submit" class="btn primary-btn registration-submit px-5">
                                            <i class="lni lni-checkmark-circle me-1"></i> Kirim Pendaftaran
                                        </button>
                                    </div>
                                    <p class="mt-3 mb-0 text-muted">Data pendaftaran akan ditinjau oleh admin madrasah.</p>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== REGISTER / PPDB SECTION END ======-->

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-success" id="loginModalLabel">Masuk ke Akun PPDB</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted mb-4">Masukkan NISN dan password yang digunakan saat mendaftar.</p>
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <input type="hidden" name="auth_login" value="1">
                        <div class="mb-3">
                            <label for="loginNisn" class="form-label fw-semibold">NISN</label>
                            <input type="text" name="nisn" id="loginNisn" class="form-control" value="{{ old('nisn') }}" autocomplete="username" required>
                            @if ($errors->has('nisn'))
                                <div class="text-danger small mt-1">{{ $errors->first('nisn') }}</div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="loginPassword" class="form-control" autocomplete="current-password" required>
                            @if ($errors->has('password'))
                                <div class="text-danger small mt-1">{{ $errors->first('password') }}</div>
                            @endif
                        </div>
                        <button type="submit" class="btn primary-btn w-100">Masuk</button>
                    </form>
                    <p class="text-center text-muted mt-3 mb-0">Belum punya akun? <a href="{{ route('registrasi.index') }}" class="text-success fw-semibold">Daftar PPDB</a></p>
                </div>
            </div>
        </div>
    </div>

    <!--====== FOOTER AREA START ======-->
    <footer class="footer-area footer-eleven">
        <div class="footer-top">
            <div class="container">
                <div class="inner-content text-center">
                    <p class="copyright-text">
                        <span>© 2026 MTs Serpong.</span> Hak Cipta Dilindungi Undang-Undang.
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <!--====== FOOTER AREA END ======-->

    <a href="#" class="scroll-top btn-hover">
        <i class="lni lni-chevron-up"></i>
    </a>

    <!--====== JS ======-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @if (old('auth_login'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('loginModal')).show();
            });
        </script>
    @endif
</body>

</html>
