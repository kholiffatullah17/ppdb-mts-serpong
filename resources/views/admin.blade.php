<!DOCTYPE html>
<html lang="id">

<head>
  <!--====== Required meta tags ======-->
  <meta charset="utf-8" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="description" content="Dashboard Admin - MTs Serpong" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="robots" content="noindex,nofollow,noarchive" />

  <!--====== Title ======-->
  <title>Dashboard Admin - MTs SERPONG</title>

  <!--====== Favicon Icon ======-->
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/svg" />

  <!--====== Bootstrap css ======-->
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.css" />

  <!--====== Line Icons css ======-->
  <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}" />

  <!--====== DataTables Bootstrap 5 CSS ======-->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />

  <!--====== Style css ======-->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

  <style>
    /* Admin Custom Styling */
    body {
      background-color: var(--light-2);
    }

    .admin-wrapper {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar Admin */
    .admin-sidebar {
      width: 260px;
      background-color: var(--primary);
      color: var(--white);
      flex-shrink: 0;
      transition: all 0.3s ease;
    }

    .admin-sidebar .sidebar-brand {
      padding: 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .admin-sidebar .nav-link {
      color: rgba(255, 255, 255, 0.8);
      padding: 12px 20px;
      font-size: 15px;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: all 0.2s;
    }

    .admin-sidebar .nav-link:hover,
    .admin-sidebar .nav-link.active {
      color: var(--white);
      background-color: rgba(255, 255, 255, 0.15);
      border-left: 4px solid var(--accent);
    }

    /* Main Content */
    .admin-content {
      flex-grow: 1;
      padding: 25px;
      overflow-x: hidden;
    }

    .stat-card {
      background: var(--white);
      border-radius: 10px;
      padding: 20px;
      box-shadow: var(--shadow-1);
      border-left: 5px solid var(--primary);
      transition: transform 0.2s;
    }

    .stat-card:hover {
      transform: translateY(-3px);
    }

    .stat-card .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 8px;
      background: var(--primary-light);
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
    }

    .table-card {
      background: var(--white);
      border-radius: 10px;
      padding: 20px;
      box-shadow: var(--shadow-1);
      margin-bottom: 25px;
    }

    #tablePPDB tbody tr[data-registration-id] {
      cursor: pointer;
    }

    .registration-modal .modal-content {
      border: 0;
      border-radius: 12px;
    }

    .registration-modal #registrationForm,
    .berita-modal #beritaForm {
      display: flex;
      flex: 1 1 auto;
      flex-direction: column;
      min-height: 0;
    }

    .registration-modal .modal-body,
    .berita-modal .modal-body {
      min-height: 0;
      overflow-y: auto;
    }

    /* Custom style DataTables pagination */
    .page-item.active .page-link {
      background-color: var(--primary);
      border-color: var(--primary);
    }

    @media (max-width: 991px) {
      .admin-wrapper {
        flex-direction: column;
      }
      .admin-sidebar {
        width: 100%;
      }
    }
  </style>
</head>

<body>

  <div class="admin-wrapper">
    <!-- Sidebar Admin Start -->
    <aside class="admin-sidebar">
      <div class="sidebar-brand">
        <h4 class="text-white fw-bold m-0"><i class="lni lni-graduation me-2"></i>MTs Serpong</h4>
        <small class="text-white-50">Panel Administrasi</small>
      </div>

      <ul class="nav flex-column my-3">
        <li class="nav-item">
          <a class="nav-link active" href="#dashboard"><i class="lni lni-grid-alt"></i> Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#pendaftaran"><i class="lni lni-users"></i> Data PPDB</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#biaya"><i class="lni lni-coin"></i> Biaya Pendaftaran</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#promo-banner"><i class="lni lni-popup"></i> Popup Banner</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#tenaga-pendidik"><i class="lni lni-users"></i> Tenaga Pendidik</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#ekstrakurikuler"><i class="lni lni-star"></i> Ekstrakurikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#berita"><i class="lni lni-books-2"></i></i> Kelola Blog & Berita</a>
        </li>
        <li class="nav-item mt-4">
          <a class="nav-link" href="{{ route('home') }}"><i class="lni lni-home"></i> Kembali ke Website</a>
        </li>
        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link text-warning w-100 border-0 bg-transparent text-start">
              <i class="lni lni-exit"></i> Keluar
            </button>
          </form>
        </li>
      </ul>
    </aside>
    <!-- Sidebar Admin End -->

    <!-- Main Content Start -->
    <main class="admin-content" id="dashboard">
      
      <!-- Header Topbar -->
      <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
        <div>
          <h4 class="fw-bold m-0 text-dark-1">Dashboard Administrasi</h4>
          <small class="text-muted">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong></small>
        </div>
        <div class="d-flex align-items-center gap-3">
          <span class="badge bg-success py-2 px-3">Panel Admin</span>
          <span class="rounded-circle bg-light text-success d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </span>
        </div>
      </div>

      <!-- Cards Statistik -->
      <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl">
          <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
              <small class="text-muted">Total Pendaftar</small>
              <h3 class="fw-bold m-0 mt-1">{{ $totalPendaftar }}</h3>
            </div>
            <div class="stat-icon">
              <i class="lni lni-users"></i>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl">
          <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #13d527;">
            <div>
              <small class="text-muted">Lulus Seleksi</small>
              <h3 class="fw-bold m-0 mt-1 text-success">{{ $lulusSeleksi }}</h3>
            </div>
            <div class="stat-icon bg-light-success text-success">
              <i class="lni lni-checkmark-circle"></i>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl">
          <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #dbbb25;">
            <div>
              <small class="text-muted">Menunggu Verifikasi</small>
              <h3 class="fw-bold m-0 mt-1 text-warning">{{ $pending }}</h3>
            </div>
            <div class="stat-icon bg-light-warning text-warning">
              <i class="lni lni-timer"></i>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl">
          <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #e6185e;">
            <div>
              <small class="text-muted">Gagal Seleksi</small>
              <h3 class="fw-bold m-0 mt-1 text-danger">{{ $gagalSeleksi }}</h3>
            </div>
            <div class="stat-icon bg-light-danger text-danger">
              <i class="lni lni-close"></i>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-xl">
          <div class="stat-card d-flex justify-content-between align-items-center" style="border-left-color: #e6185e;">
            <div>
              <small class="text-muted">Total Berita</small>
              <h3 class="fw-bold m-0 mt-1 text-danger">{{ $totalBerita }}</h3>
            </div>
            <div class="stat-icon bg-light-danger text-danger">
              <i class="lni lni-paperclip"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabel Data Pendaftaran PPDB Terbaru dengan DataTables -->
      <div class="table-card" id="pendaftaran">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="fw-bold m-0"><i class="lni lni-users me-2 text-primary"></i>Pendaftaran Siswa Baru</h5>
          <a href="{{ route('admin.registrasi.export') }}" class="btn btn-success">
            <i class="lni lni-download me-1" aria-hidden="true"></i>Export CSV
          </a>
        </div>

        @if (session('status-updated'))
          <div class="alert alert-success" role="status">{{ session('status-updated') }}</div>
        @endif
        @if ($errors->any())
          <div class="alert alert-danger" role="alert">Periksa kembali data pendaftar. Ada data yang belum valid.</div>
        @endif

        <div class="table-responsive">
          <table id="tablePPDB" class="table table-striped table-hover align-middle w-100">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Sekolah Asal</th>
                <th>No. WhatsApp</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($dataPPDB as $pendaftar)
                <tr data-registration-id="{{ $pendaftar->id }}"
                  data-nama-lengkap="{{ $pendaftar->nama_lengkap }}"
                  data-nisn="{{ $pendaftar->nisn }}"
                  data-tempat-lahir="{{ $pendaftar->tempat_lahir }}"
                  data-tanggal-lahir="{{ $pendaftar->tanggal_lahir }}"
                  data-jenis-kelamin="{{ $pendaftar->jenis_kelamin }}"
                  data-sekolah-asal="{{ $pendaftar->sekolah_asal }}"
                  data-nama-ortu="{{ $pendaftar->nama_ortu }}"
                  data-whatsapp="{{ $pendaftar->whatsapp }}"
                  data-email="{{ $pendaftar->email }}"
                  data-pekerjaan-ortu="{{ $pendaftar->pekerjaan_ortu }}"
                  data-alamat="{{ $pendaftar->alamat }}"
                  data-status="{{ $pendaftar->status }}"
                  title="Klik untuk melihat dan mengubah data pendaftar">
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $pendaftar->nisn }}</td>
                  <td>{{ $pendaftar->nama_lengkap }}</td>
                  <td>{{ $pendaftar->sekolah_asal }}</td>
                  <td>{{ $pendaftar->whatsapp }}</td>
                  <td>
                    @php
                      [$statusLabel, $statusClass] = match ($pendaftar->status) {
                          'Diterima' => ['Lulus Seleksi', 'bg-success'],
                          'Ditolak' => ['Gagal Seleksi', 'bg-danger'],
                          default => ['Menunggu Verifikasi', 'bg-warning text-dark'],
                      };
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-primary js-open-registration"
                      aria-label="Lihat dan edit data {{ $pendaftar->nama_lengkap }}">
                      <i class="lni lni-pencil me-1" aria-hidden="true"></i>Detail / Edit
                    </button>
                    <form action="{{ route('admin.registrasi.delete', $pendaftar) }}" method="POST"
                      class="d-inline js-delete-registration-form" data-student-name="{{ $pendaftar->nama_lengkap }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger"
                        aria-label="Hapus data {{ $pendaftar->nama_lengkap }}">
                        <i class="lni lni-trash-can me-1" aria-hidden="true"></i>Hapus
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal fade registration-modal" id="registrationModal" tabindex="-1"
        aria-labelledby="registrationModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">
            <form id="registrationForm" method="POST">
              @csrf
              @method('PATCH')
              <input type="hidden" name="registration_id" id="registrationId" value="{{ old('registration_id') }}">
              <div class="modal-header">
                <div>
                  <h5 class="modal-title fw-bold" id="registrationModalTitle">Data Pendaftar</h5>
                  <small class="text-muted">Periksa dan ubah data pendaftaran siswa</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
                @if (session('status-updated'))
                  <div class="alert alert-success" role="status">{{ session('status-updated') }}</div>
                @endif
                @if ($errors->any())
                  <div class="alert alert-danger" role="alert">Perubahan belum tersimpan. Periksa kembali isian yang ditandai.</div>
                @endif
                <div class="row g-3">
                  <div class="col-12">
                    <label for="registrationStatus" class="form-label fw-semibold">Status pendaftaran</label>
                    <select id="registrationStatus" name="status" class="form-select" required>
                      <option value="Pending" @selected(old('status') === 'Pending')>Menunggu Verifikasi</option>
                      <option value="Diterima" @selected(old('status') === 'Diterima')>Lulus Seleksi</option>
                      <option value="Ditolak" @selected(old('status') === 'Ditolak')>Gagal Seleksi</option>
                    </select>
                    @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationName" class="form-label">Nama lengkap</label>
                    <input id="registrationName" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required maxlength="255">
                    @error('nama_lengkap')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationNisn" class="form-label">NISN</label>
                    <input id="registrationNisn" name="nisn" class="form-control" value="{{ old('nisn') }}" required maxlength="255">
                    @error('nisn')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationBirthPlace" class="form-label">Tempat lahir</label>
                    <input id="registrationBirthPlace" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" required maxlength="255">
                    @error('tempat_lahir')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationBirthDate" class="form-label">Tanggal lahir</label>
                    <input id="registrationBirthDate" name="tanggal_lahir" type="date" class="form-control" value="{{ old('tanggal_lahir') }}" required>
                    @error('tanggal_lahir')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationGender" class="form-label">Jenis kelamin</label>
                    <select id="registrationGender" name="jenis_kelamin" class="form-select" required>
                      <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                      <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationSchool" class="form-label">Sekolah asal</label>
                    <input id="registrationSchool" name="sekolah_asal" class="form-control" value="{{ old('sekolah_asal') }}" required maxlength="255">
                    @error('sekolah_asal')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationParent" class="form-label">Nama orang tua</label>
                    <input id="registrationParent" name="nama_ortu" class="form-control" value="{{ old('nama_ortu') }}" required maxlength="255">
                    @error('nama_ortu')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationWhatsapp" class="form-label">No. WhatsApp</label>
                    <input id="registrationWhatsapp" name="whatsapp" class="form-control" value="{{ old('whatsapp') }}" required maxlength="255">
                    @error('whatsapp')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationEmail" class="form-label">Email</label>
                    <input id="registrationEmail" name="email" type="email" class="form-control" value="{{ old('email') }}" maxlength="255">
                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6">
                    <label for="registrationParentJob" class="form-label">Pekerjaan orang tua</label>
                    <input id="registrationParentJob" name="pekerjaan_ortu" class="form-control" value="{{ old('pekerjaan_ortu') }}" maxlength="255">
                    @error('pekerjaan_ortu')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-12">
                    <label for="registrationAddress" class="form-label">Alamat</label>
                    <textarea id="registrationAddress" name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
                    @error('alamat')<div class="text-danger small">{{ $message }}</div>@enderror
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="submitRegistration">
                  <i class="lni lni-save me-1" aria-hidden="true"></i>Submit Perubahan
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Kelola Popup Banner -->
      <div class="table-card" id="promo-banner">
        <div class="mb-4">
          <h5 class="fw-bold m-0"><i class="lni lni-popup me-2 text-primary"></i>Kelola Popup Banner</h5>
          <p class="text-muted small mb-0 mt-2">Gambar akan muncul sebagai popup di halaman utama.</p>
        </div>

        @if (session('promo-banner-status'))
          <div class="alert alert-success" role="status">{{ session('promo-banner-status') }}</div>
        @endif
        @if ($errors->promoBanner->any())
          <div class="alert alert-danger" role="alert">Popup banner belum tersimpan. Periksa kembali isian yang ditandai.</div>
        @endif

        <form action="{{ $promoBanner ? route('admin.promo-banner.update', $promoBanner) : route('admin.promo-banner.store') }}"
          method="POST" enctype="multipart/form-data">
          @csrf
          @if ($promoBanner)
            @method('PATCH')
          @endif
          <div class="mb-3">
            <label for="promoBannerImage" class="form-label">Gambar popup (maks. 5 MB)</label>
            <input id="promoBannerImage" name="gambar" type="file" class="form-control" accept="image/*"
              {{ $promoBanner ? '' : 'required' }}>
            @error('gambar', 'promoBanner')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
          @if ($promoBanner)
            <div class="mb-3">
              <span class="form-label d-block">Gambar saat ini</span>
              <img src="{{ $promoBanner->image_url }}" alt="{{ $promoBanner->alt_text }}"
                class="img-thumbnail" style="max-width: 320px; max-height: 180px; object-fit: contain;">
            </div>
          @endif
          <div class="mb-3">
            <label for="promoBannerAltText" class="form-label">Teks alternatif gambar</label>
            <input id="promoBannerAltText" name="alt_text" class="form-control"
              value="{{ old('alt_text', $promoBanner?->alt_text) }}" required maxlength="255">
            @error('alt_text', 'promoBanner')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              {{ $promoBanner ? 'Simpan Perubahan' : 'Tambah Popup Banner' }}
            </button>
          </div>
        </form>
        @if ($promoBanner)
          <form action="{{ route('admin.promo-banner.delete', $promoBanner) }}" method="POST"
            class="js-delete-promo-banner-form mt-2">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Hapus Popup Banner</button>
          </form>
        @endif
      </div>

      <!-- Kelola Biaya Pendaftaran -->
      <div class="table-card" id="biaya">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="fw-bold m-0"><i class="lni lni-coin me-2 text-primary"></i>Kelola Biaya Pendaftaran</h5>
          <button type="button" class="btn btn-primary" id="createBiayaButton">
            <i class="lni lni-plus me-1" aria-hidden="true"></i>Tambah Biaya
          </button>
        </div>

        @if (session('biaya-status'))
          <div class="alert alert-success" role="status">{{ session('biaya-status') }}</div>
        @endif
        @if ($errors->biaya->any())
          <div class="alert alert-danger" role="alert">Biaya belum tersimpan. Periksa kembali isian yang ditandai.</div>
        @endif

        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle w-100">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama Biaya</th>
                <th>Kategori</th>
                <th class="text-end">Nominal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($dataBiaya as $biaya)
                <tr data-biaya-id="{{ $biaya->id }}"
                  data-nama="{{ $biaya->nama }}"
                  data-kategori="{{ $biaya->kategori }}"
                  data-nominal="{{ $biaya->nominal }}">
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $biaya->nama }}</td>
                  <td>{{ ['formulir' => 'Formulir Pendaftaran', 'administrasi' => 'Administrasi Keuangan', 'seragam' => 'Seragam'][$biaya->kategori] ?? $biaya->kategori }}</td>
                  <td class="text-end">Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</td>
                  <td class="text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary js-edit-biaya">Edit</button>
                    <form action="{{ route('admin.biaya.delete', $biaya) }}" method="POST"
                      class="d-inline js-delete-biaya-form" data-biaya-name="{{ $biaya->nama }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada data biaya pendaftaran.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal fade" id="biayaAdminModal" tabindex="-1" aria-labelledby="biayaAdminModalTitle" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form id="biayaForm" action="{{ route('admin.biaya.store') }}" method="POST">
              @csrf
              @method('PATCH')
              <input type="hidden" name="biaya_id" id="biayaId" value="{{ old('biaya_id') }}">
              <div class="modal-header">
                <h5 class="modal-title fw-bold" id="biayaAdminModalTitle">Tambah Biaya</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="biayaNama" class="form-label">Nama biaya</label>
                  <input id="biayaNama" name="nama" class="form-control" value="{{ old('nama') }}" required maxlength="255">
                  @error('nama', 'biaya')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="biayaKategori" class="form-label">Kategori</label>
                  <select id="biayaKategori" name="kategori" class="form-select" required>
                    <option value="formulir" @selected(old('kategori') === 'formulir')>Formulir Pendaftaran</option>
                    <option value="administrasi" @selected(old('kategori', 'administrasi') === 'administrasi')>Administrasi Keuangan</option>
                    <option value="seragam" @selected(old('kategori') === 'seragam')>Seragam</option>
                  </select>
                  @error('kategori', 'biaya')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="biayaNominal" class="form-label">Nominal (Rp)</label>
                  <input id="biayaNominal" name="nominal" type="number" class="form-control"
                    value="{{ old('nominal') }}" min="0" step="1" required>
                  @error('nominal', 'biaya')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="submitBiaya">Simpan Biaya</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Kelola Tenaga Pendidik -->
      <div class="table-card" id="tenaga-pendidik">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="fw-bold m-0"><i class="lni lni-users me-2 text-primary"></i>Kelola Tenaga Pendidik</h5>
          <button type="button" class="btn btn-primary" id="createTenagaPendidikButton">
            <i class="lni lni-plus me-1" aria-hidden="true"></i>Tambah Tenaga Pendidik
          </button>
        </div>

        @if (session('tenaga-pendidik-status'))
          <div class="alert alert-success" role="status">{{ session('tenaga-pendidik-status') }}</div>
        @endif
        @if ($errors->tenagaPendidik->any())
          <div class="alert alert-danger" role="alert">Data tenaga pendidik belum tersimpan. Periksa kembali isian yang ditandai.</div>
        @endif

        <div class="table-responsive">
          <table id="tableTenagaPendidik" class="table table-striped table-hover align-middle w-100">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($dataTenagaPendidik as $pendidik)
                <tr data-tenaga-pendidik-id="{{ $pendidik->id }}"
                  data-nama="{{ $pendidik->nama }}"
                  data-jabatan="{{ $pendidik->jabatan }}"
                  data-deskripsi="{{ $pendidik->deskripsi }}"
                  data-foto="{{ $pendidik->foto }}">
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $pendidik->nama }}</td>
                  <td>{{ $pendidik->jabatan }}</td>
                  <td class="text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary js-edit-tenaga-pendidik">Edit</button>
                    <form action="{{ route('admin.tenaga-pendidik.delete', $pendidik) }}" method="POST"
                      class="d-inline js-delete-tenaga-pendidik-form" data-pendidik-name="{{ $pendidik->nama }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal fade berita-modal" id="tenagaPendidikModal" tabindex="-1"
        aria-labelledby="tenagaPendidikModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">
            <form id="tenagaPendidikForm" action="{{ route('admin.tenaga-pendidik.store') }}" method="POST"
              enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <input type="hidden" name="tenaga_pendidik_id" id="tenagaPendidikId" value="{{ old('tenaga_pendidik_id') }}">
              <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tenagaPendidikModalTitle">Tambah Tenaga Pendidik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="tenagaPendidikNama" class="form-label">Nama</label>
                  <input id="tenagaPendidikNama" name="nama" class="form-control" value="{{ old('nama') }}" required maxlength="255">
                  @error('nama', 'tenagaPendidik')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="tenagaPendidikJabatan" class="form-label">Jabatan</label>
                  <input id="tenagaPendidikJabatan" name="jabatan" class="form-control" value="{{ old('jabatan') }}" required maxlength="255">
                  @error('jabatan', 'tenagaPendidik')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="tenagaPendidikDeskripsi" class="form-label">Deskripsi (opsional)</label>
                  <textarea id="tenagaPendidikDeskripsi" name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
                  @error('deskripsi', 'tenagaPendidik')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="tenagaPendidikFoto" class="form-label">Foto (opsional, maks. 2 MB)</label>
                  <input id="tenagaPendidikFoto" name="foto" type="file" class="form-control" accept="image/*">
                  @error('foto', 'tenagaPendidik')<div class="text-danger small">{{ $message }}</div>@enderror
                  <div id="tenagaPendidikCurrentPhoto" class="small text-muted mt-2"></div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="submitTenagaPendidik">Simpan Data</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Kelola Ekstrakurikuler -->
      <div class="table-card" id="ekstrakurikuler">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="fw-bold m-0"><i class="lni lni-star me-2 text-primary"></i>Kelola Ekstrakurikuler</h5>
          <button type="button" class="btn btn-primary" id="createEkstrakurikulerButton">
            <i class="lni lni-plus me-1" aria-hidden="true"></i>Tambah Kegiatan
          </button>
        </div>

        @if (session('ekstrakurikuler-status'))
          <div class="alert alert-success" role="status">{{ session('ekstrakurikuler-status') }}</div>
        @endif
        @if ($errors->ekstrakurikuler->any())
          <div class="alert alert-danger" role="alert">Data ekstrakurikuler belum tersimpan. Periksa kembali isian yang ditandai.</div>
        @endif

        <div class="table-responsive">
          <table id="tableEkstrakurikuler" class="table table-striped table-hover align-middle w-100">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Deskripsi</th>
                <th>Ikon</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($dataEkstrakurikuler as $kegiatan)
                <tr data-ekstrakurikuler-id="{{ $kegiatan->id }}"
                  data-nama="{{ $kegiatan->nama }}"
                  data-deskripsi="{{ $kegiatan->deskripsi }}"
                  data-ikon="{{ $kegiatan->ikon }}">
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $kegiatan->nama }}</td>
                  <td>{{ $kegiatan->deskripsi }}</td>
                  <td><i class="{{ $kegiatan->ikon }}" aria-hidden="true"></i> {{ $kegiatan->ikon }}</td>
                  <td class="text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary js-edit-ekstrakurikuler">Edit</button>
                    <form action="{{ route('admin.ekstrakurikuler.delete', $kegiatan) }}" method="POST"
                      class="d-inline js-delete-ekstrakurikuler-form" data-kegiatan-name="{{ $kegiatan->nama }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal fade berita-modal" id="ekstrakurikulerModal" tabindex="-1"
        aria-labelledby="ekstrakurikulerModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">
            <form id="ekstrakurikulerForm" action="{{ route('admin.ekstrakurikuler.store') }}" method="POST">
              @csrf
              @method('PATCH')
              <input type="hidden" name="ekstrakurikuler_id" id="ekstrakurikulerId" value="{{ old('ekstrakurikuler_id') }}">
              <div class="modal-header">
                <h5 class="modal-title fw-bold" id="ekstrakurikulerModalTitle">Tambah Ekstrakurikuler</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="ekstrakurikulerNama" class="form-label">Nama kegiatan</label>
                  <input id="ekstrakurikulerNama" name="nama" class="form-control" value="{{ old('nama') }}" required maxlength="255">
                  @error('nama', 'ekstrakurikuler')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="ekstrakurikulerDeskripsi" class="form-label">Deskripsi</label>
                  <textarea id="ekstrakurikulerDeskripsi" name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
                  @error('deskripsi', 'ekstrakurikuler')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="ekstrakurikulerIkon" class="form-label">Kelas ikon Lineicons</label>
                  <input id="ekstrakurikulerIkon" name="ikon" class="form-control" value="{{ old('ikon') }}"
                    placeholder="lni lni-music" required maxlength="255">
                  <div class="form-text">Contoh: <code>lni lni-music</code> atau <code>lni lni-basketball</code>.</div>
                  @error('ikon', 'ekstrakurikuler')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="submitEkstrakurikuler">Simpan Kegiatan</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Kelola Berita / Artikel dengan DataTables -->
      <div class="table-card" id="berita">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="fw-bold m-0"><i class="lni lni-newspaper me-2 text-primary"></i>Kelola Blog & Berita</h5>
          <button type="button" class="btn btn-primary" id="createBeritaButton">
            <i class="lni lni-plus me-1" aria-hidden="true"></i>Tambah Blog
          </button>
        </div>

        @if (session('berita-status'))
          <div class="alert alert-success" role="status">{{ session('berita-status') }}</div>
        @endif
        @if ($errors->berita->any())
          <div class="alert alert-danger" role="alert">Berita belum tersimpan. Periksa kembali isian yang ditandai.</div>
        @endif

        <div class="table-responsive">
          <table id="tableBerita" class="table table-striped table-hover align-middle w-100">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Judul Berita</th>
                <th>Kategori</th>
                <th>Tanggal Upload</th>
                <th>Foto Galeri</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($dataBerita as $berita)
                <tr data-berita-id="{{ $berita->id }}"
                  data-judul="{{ $berita->judul }}"
                  data-kategori="{{ $berita->kategori }}"
                  data-konten="{{ $berita->konten }}"
                  data-gambar="{{ $berita->gambar }}"
                  data-fotos="{{ $berita->fotos->map(fn ($foto) => ['id' => $foto->id, 'path' => $foto->path])->values()->toJson() }}">
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $berita->judul ?: 'Judul belum diisi' }}</td>
                  <td>{{ $berita->kategori ?: 'Belum dikategorikan' }}</td>
                  <td>{{ $berita->created_at?->format('d M Y') }}</td>
                  <td>{{ $berita->fotos->count() }} foto</td>
                  <td class="text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary js-edit-berita">Edit</button>
                    <form action="{{ route('admin.berita.delete', $berita) }}" method="POST"
                      class="d-inline js-delete-berita-form" data-berita-title="{{ $berita->judul }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal fade berita-modal" id="beritaModal" tabindex="-1" aria-labelledby="beritaModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">
            <form id="beritaForm" action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <input type="hidden" name="berita_id" id="beritaId" value="{{ old('berita_id') }}">
              <div class="modal-header">
                <h5 class="modal-title fw-bold" id="beritaModalTitle">Tambah Berita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label for="beritaJudul" class="form-label">Judul berita</label>
                  <input id="beritaJudul" name="judul" class="form-control" value="{{ old('judul') }}" required maxlength="255">
                  @error('judul', 'berita')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="beritaKategori" class="form-label">Kategori</label>
                  <input id="beritaKategori" name="kategori" class="form-control" value="{{ old('kategori') }}" required maxlength="255">
                  @error('kategori', 'berita')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="beritaKonten" class="form-label">Konten blog</label>
                  <textarea id="beritaKonten" name="konten" class="form-control" rows="6">{{ old('konten') }}</textarea>
                  @error('konten', 'berita')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label for="beritaGambar" class="form-label">Foto utama (opsional, maks. 2 MB)</label>
                  <input id="beritaGambar" name="gambar" type="file" class="form-control" accept="image/*">
                  @error('gambar', 'berita')<div class="text-danger small">{{ $message }}</div>@enderror
                  <div id="beritaCurrentImage" class="small text-muted mt-2"></div>
                </div>
                <div class="mb-3">
                  <label for="beritaFotos" class="form-label">Foto galeri (opsional, pilih beberapa foto)</label>
                  <input id="beritaFotos" name="fotos[]" type="file" class="form-control" accept="image/*" multiple>
                  <div class="form-text">Setiap foto maksimal 2 MB. Foto lama tetap tersimpan kecuali dipilih untuk dihapus.</div>
                  @foreach ($errors->berita->get('fotos.*') as $messages)
                    @foreach ($messages as $message)
                      <div class="text-danger small">{{ $message }}</div>
                    @endforeach
                  @endforeach
                  <div id="beritaExistingPhotos" class="d-flex flex-wrap gap-3 mt-3"></div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary" id="submitBerita">Simpan Berita</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </main>
    <!-- Main Content End -->
  </div>

  <!--====== JS Dependencies ======-->
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  
  <!-- jQuery & DataTables JS CDN -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

  <!-- Inisialisasi DataTables -->
  <script>
    $(document).ready(function () {
      // Inisialisasi Tabel PPDB
      const registrationTable = $('#tablePPDB').DataTable({
        language: {
          url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' // Bahasa Indonesia
        },
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50]
      });

      const registrationModalElement = document.getElementById('registrationModal');
      const registrationModal = new bootstrap.Modal(registrationModalElement);
      const registrationForm = document.getElementById('registrationForm');
      const registrationFieldMap = {
        namaLengkap: 'registrationName',
        nisn: 'registrationNisn',
        tempatLahir: 'registrationBirthPlace',
        tanggalLahir: 'registrationBirthDate',
        jenisKelamin: 'registrationGender',
        sekolahAsal: 'registrationSchool',
        namaOrtu: 'registrationParent',
        whatsapp: 'registrationWhatsapp',
        email: 'registrationEmail',
        pekerjaanOrtu: 'registrationParentJob',
        alamat: 'registrationAddress',
        status: 'registrationStatus'
      };

      function openRegistrationModal(row) {
        const statusRoute = @json(route('admin.registrasi.update', ['registrasi' => '__ID__']));
        registrationForm.action = statusRoute.replace('__ID__', encodeURIComponent(row.dataset.registrationId));
        document.getElementById('registrationId').value = row.dataset.registrationId;

        Object.entries(registrationFieldMap).forEach(function ([dataKey, fieldId]) {
          document.getElementById(fieldId).value = row.dataset[dataKey] || '';
        });

        registrationModal.show();
      }

      $('#tablePPDB tbody').on('click', 'tr[data-registration-id]', function (event) {
        if (event.target.closest('button')) {
          return;
        }

        openRegistrationModal(this);
      });

      $('#tablePPDB tbody').on('click', '.js-open-registration', function () {
        openRegistrationModal(this.closest('tr[data-registration-id]'));
      });

      registrationForm.addEventListener('submit', function (event) {
        const name = document.getElementById('registrationName').value;
        if (!window.confirm('Apakah Anda yakin ingin memperbarui data pendaftar ' + name + '?')) {
          event.preventDefault();
        }
      });

      $('#tablePPDB tbody').on('submit', '.js-delete-registration-form', function (event) {
        const name = this.dataset.studentName;
        if (!window.confirm('Apakah Anda yakin ingin menghapus data pendaftar ' + name + '? Data pendaftaran yang dihapus tidak dapat dikembalikan.')) {
          event.preventDefault();
        }
      });

      @if ($errors->default->any())
        const previousRegistrationId = document.getElementById('registrationId').value;
        const previousRow = registrationTable.rows().nodes().toArray().find(function (row) {
          return row.dataset.registrationId === previousRegistrationId;
        });
        if (previousRow) {
          $(previousRow).trigger('click');
          @foreach (['nama_lengkap' => 'registrationName', 'nisn' => 'registrationNisn', 'tempat_lahir' => 'registrationBirthPlace', 'tanggal_lahir' => 'registrationBirthDate', 'jenis_kelamin' => 'registrationGender', 'sekolah_asal' => 'registrationSchool', 'nama_ortu' => 'registrationParent', 'whatsapp' => 'registrationWhatsapp', 'email' => 'registrationEmail', 'pekerjaan_ortu' => 'registrationParentJob', 'alamat' => 'registrationAddress', 'status' => 'registrationStatus'] as $field => $elementId)
            @if (old($field) !== null)
              document.getElementById('{{ $elementId }}').value = @json(old($field));
            @endif
          @endforeach
        }
      @endif

      const biayaModal = new bootstrap.Modal(document.getElementById('biayaAdminModal'));
      const biayaForm = document.getElementById('biayaForm');
      const biayaMethod = biayaForm.querySelector('input[name="_method"]');
      const biayaRoute = @json(route('admin.biaya.update', ['biaya' => '__ID__']));

      function openCreateBiayaModal() {
        biayaForm.reset();
        biayaForm.action = @json(route('admin.biaya.store'));
        biayaMethod.disabled = true;
        document.getElementById('biayaId').value = '';
        document.getElementById('biayaAdminModalTitle').textContent = 'Tambah Biaya';
        document.getElementById('submitBiaya').textContent = 'Simpan Biaya';
        biayaModal.show();
      }

      function openEditBiayaModal(row) {
        biayaForm.action = biayaRoute.replace('__ID__', encodeURIComponent(row.dataset.biayaId));
        biayaMethod.disabled = false;
        document.getElementById('biayaId').value = row.dataset.biayaId;
        document.getElementById('biayaNama').value = row.dataset.nama || '';
        document.getElementById('biayaKategori').value = row.dataset.kategori || 'administrasi';
        document.getElementById('biayaNominal').value = row.dataset.nominal || '';
        document.getElementById('biayaAdminModalTitle').textContent = 'Edit Biaya';
        document.getElementById('submitBiaya').textContent = 'Simpan Perubahan';
        biayaModal.show();
      }

      document.getElementById('createBiayaButton').addEventListener('click', openCreateBiayaModal);
      document.querySelectorAll('.js-edit-biaya').forEach(function (button) {
        button.addEventListener('click', function () {
          openEditBiayaModal(this.closest('tr[data-biaya-id]'));
        });
      });
      document.querySelectorAll('.js-delete-biaya-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!window.confirm('Apakah Anda yakin ingin menghapus biaya "' + this.dataset.biayaName + '"?')) {
            event.preventDefault();
          }
        });
      });

      @if ($errors->biaya->any())
        const previousBiayaId = document.getElementById('biayaId').value;
        const previousBiayaRow = Array.from(document.querySelectorAll('tr[data-biaya-id]')).find(function (row) {
          return row.dataset.biayaId === previousBiayaId;
        });
        if (previousBiayaRow) {
          openEditBiayaModal(previousBiayaRow);
        } else {
          openCreateBiayaModal();
        }
        @foreach (['nama' => 'biayaNama', 'kategori' => 'biayaKategori', 'nominal' => 'biayaNominal'] as $field => $elementId)
          @if (old($field) !== null)
            document.getElementById('{{ $elementId }}').value = @json(old($field));
          @endif
        @endforeach
      @endif

      // Inisialisasi Tabel Berita
      const beritaTable = $('#tableBerita').DataTable({
        language: {
          url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' // Bahasa Indonesia
        },
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50]
      });

      const beritaModal = new bootstrap.Modal(document.getElementById('beritaModal'));
      const beritaModalElement = document.getElementById('beritaModal');
      const beritaForm = document.getElementById('beritaForm');
      const beritaMethod = beritaForm.querySelector('input[name="_method"]');
      const beritaRoute = @json(route('admin.berita.update', ['berita' => '__ID__']));
      const beritaKonten = $('#beritaKonten');
      const beritaExistingPhotos = document.getElementById('beritaExistingPhotos');
      const storageUrl = @json(asset('storage').'/');
      let beritaEditorInitialized = false;

      function setBeritaKonten(content) {
        if (beritaEditorInitialized) {
          beritaKonten.summernote('code', content || '');
        } else {
          beritaKonten.val(content || '');
        }
      }

      beritaModalElement.addEventListener('shown.bs.modal', function () {
        if (beritaEditorInitialized) {
          return;
        }

        beritaKonten.summernote({
          height: 260,
          placeholder: 'Tulis konten blog di sini...',
          styleTags: ['p', 'blockquote', 'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
          toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'table', 'hr']],
            ['view', ['fullscreen']]
          ]
        });
        beritaEditorInitialized = true;
      });

      beritaForm.addEventListener('submit', function () {
        if (beritaEditorInitialized) {
          beritaKonten.val(beritaKonten.summernote('code'));
        }
      });

      function openCreateBeritaModal() {
        beritaForm.reset();
        setBeritaKonten('');
        beritaForm.action = @json(route('admin.berita.store'));
        beritaMethod.disabled = true;
        document.getElementById('beritaId').value = '';
        document.getElementById('beritaModalTitle').textContent = 'Tambah Berita';
        document.getElementById('submitBerita').textContent = 'Simpan Berita';
        document.getElementById('beritaCurrentImage').textContent = '';
        beritaExistingPhotos.replaceChildren();
        beritaModal.show();
      }

      function openEditBeritaModal(row) {
        beritaForm.action = beritaRoute.replace('__ID__', encodeURIComponent(row.dataset.beritaId));
        beritaMethod.disabled = false;
        document.getElementById('beritaId').value = row.dataset.beritaId;
        document.getElementById('beritaJudul').value = row.dataset.judul || '';
        document.getElementById('beritaKategori').value = row.dataset.kategori || '';
        setBeritaKonten(row.dataset.konten || '');
        document.getElementById('beritaGambar').value = '';
        document.getElementById('beritaFotos').value = '';
        document.getElementById('beritaModalTitle').textContent = 'Edit Berita';
        document.getElementById('submitBerita').textContent = 'Simpan Perubahan';
        const imagePath = row.dataset.gambar;
        document.getElementById('beritaCurrentImage').textContent = imagePath
          ? 'Gambar saat ini: ' + imagePath + ' (unggah gambar baru jika ingin menggantinya)'
          : 'Belum ada gambar.';
        beritaExistingPhotos.replaceChildren();
        const existingPhotos = JSON.parse(row.dataset.fotos || '[]');
        if (existingPhotos.length === 0) {
          beritaExistingPhotos.textContent = 'Belum ada foto galeri.';
        } else {
          existingPhotos.forEach(function (foto) {
            const item = document.createElement('label');
            item.className = 'border rounded p-2 text-center';

            const image = document.createElement('img');
            image.src = storageUrl + foto.path;
            image.alt = 'Foto galeri berita';
            image.className = 'd-block rounded mb-2';
            image.style.width = '120px';
            image.style.height = '90px';
            image.style.objectFit = 'cover';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'hapus_foto[]';
            checkbox.value = foto.id;
            checkbox.className = 'form-check-input me-1';

            const text = document.createElement('span');
            text.className = 'small';
            text.textContent = 'Hapus foto';

            item.append(image, checkbox, text);
            beritaExistingPhotos.append(item);
          });
        }
        beritaModal.show();
      }

      document.getElementById('createBeritaButton').addEventListener('click', openCreateBeritaModal);
      $('#tableBerita tbody').on('click', '.js-edit-berita', function () {
        openEditBeritaModal(this.closest('tr[data-berita-id]'));
      });

      $('#tableBerita tbody').on('submit', '.js-delete-berita-form', function (event) {
        if (!window.confirm('Apakah Anda yakin ingin menghapus berita "' + this.dataset.beritaTitle + '"?')) {
          event.preventDefault();
        }
      });

      const ekstrakurikulerTable = $('#tableEkstrakurikuler').DataTable({
        language: {
          url: 'https://cdn.datatables.net/1.13.6/i18n/id.json'
        },
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50]
      });

      const ekstrakurikulerModal = new bootstrap.Modal(document.getElementById('ekstrakurikulerModal'));
      const ekstrakurikulerForm = document.getElementById('ekstrakurikulerForm');
      const ekstrakurikulerMethod = ekstrakurikulerForm.querySelector('input[name="_method"]');
      const ekstrakurikulerRoute = @json(route('admin.ekstrakurikuler.update', ['ekstrakurikuler' => '__ID__']));

      function openCreateEkstrakurikulerModal() {
        ekstrakurikulerForm.reset();
        ekstrakurikulerForm.action = @json(route('admin.ekstrakurikuler.store'));
        ekstrakurikulerMethod.disabled = true;
        document.getElementById('ekstrakurikulerId').value = '';
        document.getElementById('ekstrakurikulerModalTitle').textContent = 'Tambah Ekstrakurikuler';
        document.getElementById('submitEkstrakurikuler').textContent = 'Simpan Kegiatan';
        ekstrakurikulerModal.show();
      }

      function openEditEkstrakurikulerModal(row) {
        ekstrakurikulerForm.action = ekstrakurikulerRoute.replace('__ID__', encodeURIComponent(row.dataset.ekstrakurikulerId));
        ekstrakurikulerMethod.disabled = false;
        document.getElementById('ekstrakurikulerId').value = row.dataset.ekstrakurikulerId;
        document.getElementById('ekstrakurikulerNama').value = row.dataset.nama || '';
        document.getElementById('ekstrakurikulerDeskripsi').value = row.dataset.deskripsi || '';
        document.getElementById('ekstrakurikulerIkon').value = row.dataset.ikon || '';
        document.getElementById('ekstrakurikulerModalTitle').textContent = 'Edit Ekstrakurikuler';
        document.getElementById('submitEkstrakurikuler').textContent = 'Simpan Perubahan';
        ekstrakurikulerModal.show();
      }

      document.getElementById('createEkstrakurikulerButton').addEventListener('click', openCreateEkstrakurikulerModal);
      $('#tableEkstrakurikuler tbody').on('click', '.js-edit-ekstrakurikuler', function () {
        openEditEkstrakurikulerModal(this.closest('tr[data-ekstrakurikuler-id]'));
      });
      $('#tableEkstrakurikuler tbody').on('submit', '.js-delete-ekstrakurikuler-form', function (event) {
        if (!window.confirm('Apakah Anda yakin ingin menghapus ekstrakurikuler "' + this.dataset.kegiatanName + '"?')) {
          event.preventDefault();
        }
      });

      // Inisialisasi tabel tenaga pendidik
      const tenagaPendidikTable = $('#tableTenagaPendidik').DataTable({
        language: {
          url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50]
      });

      const tenagaPendidikModal = new bootstrap.Modal(document.getElementById('tenagaPendidikModal'));
      const tenagaPendidikForm = document.getElementById('tenagaPendidikForm');
      const tenagaPendidikMethod = tenagaPendidikForm.querySelector('input[name="_method"]');
      const tenagaPendidikRoute = @json(route('admin.tenaga-pendidik.update', ['tenagaPendidik' => '__ID__']));

      function openCreateTenagaPendidikModal() {
        tenagaPendidikForm.reset();
        tenagaPendidikForm.action = @json(route('admin.tenaga-pendidik.store'));
        tenagaPendidikMethod.disabled = true;
        document.getElementById('tenagaPendidikId').value = '';
        document.getElementById('tenagaPendidikModalTitle').textContent = 'Tambah Tenaga Pendidik';
        document.getElementById('submitTenagaPendidik').textContent = 'Simpan Data';
        document.getElementById('tenagaPendidikCurrentPhoto').textContent = '';
        tenagaPendidikModal.show();
      }

      function openEditTenagaPendidikModal(row) {
        tenagaPendidikForm.action = tenagaPendidikRoute.replace('__ID__', encodeURIComponent(row.dataset.tenagaPendidikId));
        tenagaPendidikMethod.disabled = false;
        document.getElementById('tenagaPendidikId').value = row.dataset.tenagaPendidikId;
        document.getElementById('tenagaPendidikNama').value = row.dataset.nama || '';
        document.getElementById('tenagaPendidikJabatan').value = row.dataset.jabatan || '';
        document.getElementById('tenagaPendidikDeskripsi').value = row.dataset.deskripsi || '';
        document.getElementById('tenagaPendidikFoto').value = '';
        document.getElementById('tenagaPendidikModalTitle').textContent = 'Edit Tenaga Pendidik';
        document.getElementById('submitTenagaPendidik').textContent = 'Simpan Perubahan';
        const photoPath = row.dataset.foto;
        document.getElementById('tenagaPendidikCurrentPhoto').textContent = photoPath
          ? 'Foto saat ini: ' + photoPath + ' (unggah foto baru jika ingin menggantinya)'
          : 'Belum ada foto.';
        tenagaPendidikModal.show();
      }

      document.getElementById('createTenagaPendidikButton').addEventListener('click', openCreateTenagaPendidikModal);
      $('#tableTenagaPendidik tbody').on('click', '.js-edit-tenaga-pendidik', function () {
        openEditTenagaPendidikModal(this.closest('tr[data-tenaga-pendidik-id]'));
      });
      $('#tableTenagaPendidik tbody').on('submit', '.js-delete-tenaga-pendidik-form', function (event) {
        if (!window.confirm('Apakah Anda yakin ingin menghapus data tenaga pendidik "' + this.dataset.pendidikName + '"?')) {
          event.preventDefault();
        }
      });

      @if ($errors->tenagaPendidik->any())
        const previousTenagaPendidikId = document.getElementById('tenagaPendidikId').value;
        const previousTenagaPendidikRow = tenagaPendidikTable.rows().nodes().toArray().find(function (row) {
          return row.dataset.tenagaPendidikId === previousTenagaPendidikId;
        });
        if (previousTenagaPendidikRow) {
          openEditTenagaPendidikModal(previousTenagaPendidikRow);
        } else {
          openCreateTenagaPendidikModal();
        }
        @foreach (['nama' => 'tenagaPendidikNama', 'jabatan' => 'tenagaPendidikJabatan', 'deskripsi' => 'tenagaPendidikDeskripsi'] as $field => $elementId)
          @if (old($field) !== null)
            document.getElementById('{{ $elementId }}').value = @json(old($field));
          @endif
        @endforeach
      @endif

      @if ($errors->ekstrakurikuler->any())
        const previousEkstrakurikulerId = document.getElementById('ekstrakurikulerId').value;
        const previousEkstrakurikulerRow = ekstrakurikulerTable.rows().nodes().toArray().find(function (row) {
          return row.dataset.ekstrakurikulerId === previousEkstrakurikulerId;
        });
        if (previousEkstrakurikulerRow) {
          openEditEkstrakurikulerModal(previousEkstrakurikulerRow);
        } else {
          openCreateEkstrakurikulerModal();
        }
        @foreach (['nama' => 'ekstrakurikulerNama', 'deskripsi' => 'ekstrakurikulerDeskripsi', 'ikon' => 'ekstrakurikulerIkon'] as $field => $elementId)
          @if (old($field) !== null)
            document.getElementById('{{ $elementId }}').value = @json(old($field));
          @endif
        @endforeach
      @endif

      @if ($errors->berita->any())
        const previousBeritaId = document.getElementById('beritaId').value;
        if (previousBeritaId) {
          const previousBeritaRow = beritaTable.rows().nodes().toArray().find(function (row) {
            return row.dataset.beritaId === previousBeritaId;
          });
          if (previousBeritaRow) {
            openEditBeritaModal(previousBeritaRow);
          }
        } else {
          openCreateBeritaModal();
        }
        @foreach (['judul' => 'beritaJudul', 'kategori' => 'beritaKategori'] as $field => $elementId)
          @if (old($field) !== null)
            document.getElementById('{{ $elementId }}').value = @json(old($field));
          @endif
        @endforeach
        @if (old('konten') !== null)
          setBeritaKonten(@json(old('konten')));
        @endif
      @endif

    });
  </script>
</body>

</html>