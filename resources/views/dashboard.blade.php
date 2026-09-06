<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Sistem Kepegawaian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8fafc; min-height: 100vh; }

        /* ── TOP NAVBAR ── */
        .top-navbar {
            background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
            height: 58px; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.18);
            position: sticky; top: 0; z-index: 1030;
        }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.18); border-radius: 8px;
            display: flex; align-items: center; justify-content: center; font-size: 16px;
            border: 1px solid rgba(255,255,255,0.22);
        }
        .brand-text { font-size: 15px; font-weight: 700; color: #fff; }
        .navbar-user { font-size: 13px; color: rgba(255,255,255,0.75); }
        .navbar-user strong { color: #fff; }
        .btn-logout-top {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(239,68,68,0.15); color: #fca5a5;
            border: 1.5px solid rgba(239,68,68,0.4);
            padding: 6px 14px; border-radius: 7px;
            font-size: 12px; font-weight: 600; cursor: pointer; font-family: inherit;
            transition: all 0.2s;
        }
        .btn-logout-top:hover { background: #ef4444; color: #fff; border-color: #ef4444; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 230px; min-height: calc(100vh - 58px);
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 60%, #1e3a5f 100%);
            padding: 20px 0;
            position: fixed; top: 58px; left: 0;
            box-shadow: 3px 0 16px rgba(0,0,0,0.18); z-index: 100;
        }
        .sidebar-label {
            font-size: 10px; font-weight: 700; letter-spacing: 1.2px;
            text-transform: uppercase; color: rgba(255,255,255,0.35);
            padding: 0 20px; margin: 8px 0;
        }
        .sidebar-nav { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav li a {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 20px; color: rgba(255,255,255,0.65);
            text-decoration: none; font-size: 13.5px; font-weight: 500;
            border-left: 3px solid transparent; transition: all 0.18s;
        }
        .sidebar-nav li a:hover {
            background: rgba(96,165,250,0.12);
            color: #93c5fd;
            border-left-color: rgba(96,165,250,0.5);
        }
        .sidebar-nav li a.active {
            background: rgba(96,165,250,0.18);
            color: #fff; font-weight: 700;
            border-left-color: #60a5fa;
        }
        .sidebar-nav li a i { font-size: 15px; width: 20px; text-align: center; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.08); margin: 10px 20px; }

        /* ── MAIN ── */
        .main-content { margin-left: 230px; padding: 28px 28px 48px; }

        /* ── STAT CARDS ── */
        .stat-card {
            background: #fff; border-radius: 10px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
            padding: 18px 16px;
            display: flex; align-items: center; gap: 14px;
            position: relative; overflow: hidden;
            transition: all 0.2s; text-decoration: none; color: inherit;
        }
        .stat-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 3px; border-radius: 10px 10px 0 0;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.09); color: inherit; }
        .sc-divisi::before    { background: linear-gradient(90deg,#1e40af,#3b82f6); }
        .sc-pegawai::before   { background: linear-gradient(90deg,#0891b2,#22d3ee); }
        .sc-pelatihan::before { background: linear-gradient(90deg,#7c3aed,#a78bfa); }
        .sc-mengikuti::before { background: linear-gradient(90deg,#059669,#34d399); }
        .sc-kartu::before     { background: linear-gradient(90deg,#d97706,#fbbf24); }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;
        }
        .sc-divisi    .stat-icon { background: #eff6ff; }
        .sc-pegawai   .stat-icon { background: #ecfeff; }
        .sc-pelatihan .stat-icon { background: #f5f3ff; }
        .sc-mengikuti .stat-icon { background: #f0fdf4; }
        .sc-kartu     .stat-icon { background: #fffbeb; }
        .stat-num  { font-size: 28px; font-weight: 800; color: #0f172a; line-height: 1; }
        .stat-lbl  { font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-desc { font-size: 11px; color: #9ca3af; }

        /* ── ACCORDION ── */
        .section-title {
            font-size: 14px; font-weight: 700; color: #374151;
            margin: 28px 0 14px;
            display: flex; align-items: center; gap: 8px;
        }
        .section-title::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }

        .accordion-item { border: 1px solid #e5e7eb !important; border-radius: 10px !important; overflow: hidden; margin-bottom: 12px; }
        /* Bungkus header accordion dengan flex agar tombol tambah bisa rata kanan */
        .accordion-header {
            display: flex !important;
            align-items: stretch;
        }
        .accordion-button {
            flex: 1 !important;
            color: #fff !important;
            font-weight: 700 !important; font-size: 14px !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding: 14px 20px !important;
        }
        .accordion-button::after { filter: brightness(10); }
        .accordion-button .badge { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }

        /* ── Warna per accordion ── */
        /* 1. Divisi — Biru Indigo */
        .acc-divisi-btn                      { background: linear-gradient(135deg, #1e40af, #3b82f6) !important; }
        .acc-divisi-btn:not(.collapsed)      { background: linear-gradient(135deg, #1e3a8a, #1e40af) !important; }

        /* 2. Pegawai — Hijau Emerald */
        .acc-pegawai-btn                     { background: linear-gradient(135deg, #065f46, #10b981) !important; }
        .acc-pegawai-btn:not(.collapsed)     { background: linear-gradient(135deg, #064e3b, #059669) !important; }

        /* 3. Pelatihan — Kuning Amber */
        .acc-pelatihan-btn                   { background: linear-gradient(135deg, #92400e, #f59e0b) !important; }
        .acc-pelatihan-btn:not(.collapsed)   { background: linear-gradient(135deg, #78350f, #d97706) !important; }

        /* 4. Mengikuti — Merah Maroon */
        .acc-mengikuti-btn                   { background: linear-gradient(135deg, #881337, #f43f5e) !important; }
        .acc-mengikuti-btn:not(.collapsed)   { background: linear-gradient(135deg, #6e102c, #e11d48) !important; }

        /* 5. Kartu — Ungu */
        .acc-kartu-btn                       { background: linear-gradient(135deg, #4c1d95, #8b5cf6) !important; }
        .acc-kartu-btn:not(.collapsed)       { background: linear-gradient(135deg, #3b0764, #7c3aed) !important; }

        /* Tombol tambah — di dalam button via d-flex wrapper */
        .accordion-button .btn-acc-add {
            font-size: 11.5px; font-weight: 600;
            padding: 3px 12px;
            line-height: 1.5;
            pointer-events: auto;
        }

        /* Sub-header area konten (search + tombol tambah) */
        .acc-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        .acc-toolbar .acc-search {
            position: relative;
            flex: 1;
        }
        .acc-toolbar .acc-search i {
            position: absolute;
            left: 10px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; font-size: 13px;
        }
        .acc-toolbar .acc-search input {
            width: 100%;
            padding: 7px 12px 7px 30px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 13px;
            background: #f9fafb;
            outline: none;
            transition: border-color 0.2s;
        }
        .acc-toolbar .acc-search input:focus {
            border-color: #2563eb;
            background: #fff;
        }
        .accordion-body { padding: 0 !important; }

        /* ── TABLE ── */
        .tbl-styled { width: 100%; border-collapse: collapse; margin: 0; }
        .tbl-styled thead tr { background: #f8fafc; }
        .tbl-styled th {
            font-size: 11px; font-weight: 700; color: #6b7280;
            text-transform: uppercase; letter-spacing: 0.05em;
            padding: 11px 16px; border-bottom: 2px solid #e5e7eb;
        }
        .tbl-styled td {
            padding: 13px 16px; font-size: 13px; color: #374151;
            border-bottom: 1px solid #f1f5f9; vertical-align: middle;
        }
        .tbl-styled tr:last-child td { border-bottom: none; }
        .tbl-styled tr:hover td { background: #f9fafb; }
        .tbl-no { text-align: center; width: 5%; color: #9ca3af; font-size: 12px; }

        .badge-kode  { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; border-radius:5px; padding:2px 9px; font-size:11px; font-weight:700; }
        .badge-green { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; border-radius:5px; padding:2px 9px; font-size:11px; font-weight:600; }
        .badge-date  { background:#fafafa; color:#6b7280; border:1px solid #e5e7eb; border-radius:5px; padding:2px 9px; font-size:11px; }

        .act-edit {
            display:inline-flex; align-items:center; gap:4px;
            background:#fffbeb; color:#b45309; border:1.5px solid #fde68a;
            padding:4px 11px; border-radius:6px; font-size:11px; font-weight:600;
            text-decoration:none; transition:all 0.2s;
        }
        .act-edit:hover { background:#fde68a; }
        .act-del {
            display:inline-flex; align-items:center; gap:4px;
            background:#fff1f2; color:#be123c; border:1.5px solid #fecdd3;
            padding:4px 11px; border-radius:6px; font-size:11px; font-weight:600;
            cursor:pointer; font-family:inherit; transition:all 0.2s;
        }
        .act-del:hover { background:#fecdd3; }

        .empty-row td { text-align:center; padding:32px; color:#9ca3af; font-size:13px; }
    </style>
</head>
<body>

<!-- ═══ TOP NAVBAR ═══ -->
<div class="top-navbar">
    <a href="{{ route('dashboard') }}" class="brand">
        <div class="brand-icon">🏢</div>
        <span class="brand-text">Sistem Kepegawaian</span>
    </a>
    <div class="d-flex align-items-center gap-3">
        <span class="navbar-user">Halo, <strong>{{ Auth::user()->name }}</strong></span>
        <form action="{{ route('logout') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" class="btn-logout-top">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- ═══ SIDEBAR ═══ -->
<div class="sidebar">
    <div class="sidebar-label">Menu Utama</div>
    <ul class="sidebar-nav">
        <li><a href="{{ route('dashboard') }}" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    </ul>
    <div class="sidebar-divider"></div>
    <div class="sidebar-label">Data Master</div>
    <ul class="sidebar-nav">
        <li><a href="{{ route('divisi.index') }}"><i class="bi bi-diagram-3"></i> Data Divisi</a></li>
        <li><a href="{{ route('pegawai.index') }}"><i class="bi bi-people"></i> Data Pegawai</a></li>
        <li><a href="{{ route('pelatihan.index') }}"><i class="bi bi-journal-text"></i> Data Pelatihan</a></li>
        <li><a href="{{ route('mengikuti-pelatihan.index') }}"><i class="bi bi-mortarboard"></i> Mengikuti Pelatihan</a></li>
        <li><a href="{{ route('kartu-pegawai.index') }}"><i class="bi bi-person-badge"></i> Kartu Pegawai</a></li>
    </ul>
</div>

<!-- ═══ MAIN CONTENT ═══ -->
<div class="main-content">

    <!-- ── STAT CARDS ── -->
    <div class="section-title"><i class="bi bi-bar-chart-line text-primary"></i> Ringkasan Data</div>
    <div class="row g-3 mb-2">
        <div class="col-12 col-sm-6 col-xl">
            <div class="stat-card sc-divisi">
                <div class="stat-icon">🏢</div>
                <div>
                    <div class="stat-lbl">Divisi</div>
                    <div class="stat-num">{{ $totalDivisi }}</div>
                    <div class="stat-desc">total divisi</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="stat-card sc-pegawai">
                <div class="stat-icon">👤</div>
                <div>
                    <div class="stat-lbl">Pegawai</div>
                    <div class="stat-num">{{ $totalPegawai }}</div>
                    <div class="stat-desc">total pegawai</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="stat-card sc-pelatihan">
                <div class="stat-icon">📋</div>
                <div>
                    <div class="stat-lbl">Pelatihan</div>
                    <div class="stat-num">{{ $totalPelatihan }}</div>
                    <div class="stat-desc">jenis pelatihan</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="stat-card sc-mengikuti">
                <div class="stat-icon">🎓</div>
                <div>
                    <div class="stat-lbl">Peserta</div>
                    <div class="stat-num">{{ $totalMengikuti }}</div>
                    <div class="stat-desc">ikut pelatihan</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="stat-card sc-kartu">
                <div class="stat-icon">🪪</div>
                <div>
                    <div class="stat-lbl">Kartu</div>
                    <div class="stat-num">{{ $totalKartu }}</div>
                    <div class="stat-desc">kartu terbit</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── ACCORDION TABEL ── -->
    <div class="section-title mt-4"><i class="bi bi-table text-primary"></i> Semua Data</div>

    <div class="accordion" id="mainAccordion">

        {{-- ══ 1. DIVISI ══ --}}
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button acc-divisi-btn" type="button" data-bs-toggle="collapse" data-bs-target="#acc-divisi">
                    <i class="bi bi-diagram-3 me-2"></i> Data Divisi
                    <span class="badge bg-white bg-opacity-25 text-white ms-2">{{ $totalDivisi }}</span>
                </button>
            </h2>
            <div id="acc-divisi" class="accordion-collapse collapse show" data-bs-parent="#mainAccordion">
                <div class="accordion-body">
                    <div class="acc-toolbar">
                        <div class="acc-search">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari divisi..." onkeyup="filterTable(this,'tbl-divisi')">
                        </div>
                        <a href="{{ route('divisi.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Data
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="tbl-styled" id="tbl-divisi">
                            <thead><tr>
                                <th class="tbl-no">No</th>
                                <th>Kode</th>
                                <th>Nama Divisi</th>
                                <th style="text-align:center">Aksi</th>
                            </tr></thead>
                            <tbody>
                            @forelse($dataDivisi as $d)
                            <tr>
                                <td class="tbl-no">{{ $loop->iteration }}</td>
                                <td><span class="badge-kode">{{ $d->kode }}</span></td>
                                <td>{{ $d->nama }}</td>
                                <td style="text-align:center">
                                    <a href="{{ route('divisi.edit', $d->id) }}" class="act-edit"><i class="bi bi-pencil"></i> Edit</a>
                                    <form action="{{ route('divisi.destroy', $d->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="act-del"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row"><td colspan="4">Belum ada data divisi.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ 2. PEGAWAI ══ --}}
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed acc-pegawai-btn" type="button" data-bs-toggle="collapse" data-bs-target="#acc-pegawai">
                    <i class="bi bi-people me-2"></i> Data Pegawai
                    <span class="badge bg-white bg-opacity-25 text-white ms-2">{{ $totalPegawai }}</span>
                </button>
            </h2>
            <div id="acc-pegawai" class="accordion-collapse collapse" data-bs-parent="#mainAccordion">
                <div class="accordion-body">
                    <div class="acc-toolbar">
                        <div class="acc-search">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari pegawai..." onkeyup="filterTable(this,'tbl-pegawai')">
                        </div>
                        <a href="{{ route('pegawai.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Data
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="tbl-styled" id="tbl-pegawai">
                            <thead><tr>
                                <th class="tbl-no">No</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Divisi</th>
                                <th style="text-align:center">Aksi</th>
                            </tr></thead>
                            <tbody>
                            @forelse($dataPegawai as $p)
                            <tr>
                                <td class="tbl-no">{{ $loop->iteration }}</td>
                                <td><strong>{{ $p->nama }}</strong></td>
                                <td>{{ $p->jabatan }}</td>
                                <td>{{ $p->divisi->nama ?? '-' }}</td>
                                <td style="text-align:center">
                                    <a href="{{ route('pegawai.edit', $p->id) }}" class="act-edit"><i class="bi bi-pencil"></i> Edit</a>
                                    <form action="{{ route('pegawai.delete', $p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="act-del"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row"><td colspan="5">Belum ada data pegawai.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ 3. PELATIHAN ══ --}}
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed acc-pelatihan-btn" type="button" data-bs-toggle="collapse" data-bs-target="#acc-pelatihan">
                    <i class="bi bi-journal-text me-2"></i> Data Pelatihan
                    <span class="badge bg-white bg-opacity-25 text-white ms-2">{{ $totalPelatihan }}</span>
                </button>
            </h2>
            <div id="acc-pelatihan" class="accordion-collapse collapse" data-bs-parent="#mainAccordion">
                <div class="accordion-body">
                    <div class="acc-toolbar">
                        <div class="acc-search">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari pelatihan..." onkeyup="filterTable(this,'tbl-pelatihan')">
                        </div>
                        <a href="{{ route('pelatihan.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Data
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="tbl-styled" id="tbl-pelatihan">
                            <thead><tr>
                                <th class="tbl-no">No</th>
                                <th>Nama Pelatihan</th>
                                <th>Deskripsi</th>
                                <th style="text-align:center">Aksi</th>
                            </tr></thead>
                            <tbody>
                            @forelse($dataPelatihan as $pt)
                            <tr>
                                <td class="tbl-no">{{ $loop->iteration }}</td>
                                <td><span class="badge-green">🎯 {{ $pt->nama_pelatihan }}</span></td>
                                <td style="color:#6b7280;font-size:12px;">{{ $pt->deskripsi ?? '-' }}</td>
                                <td style="text-align:center">
                                    <a href="{{ route('pelatihan.edit', $pt->id) }}" class="act-edit"><i class="bi bi-pencil"></i> Edit</a>
                                    <form action="{{ route('pelatihan.delete', $pt->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="act-del"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row"><td colspan="4">Belum ada data pelatihan.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ 4. MENGIKUTI PELATIHAN ══ --}}
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed acc-mengikuti-btn" type="button" data-bs-toggle="collapse" data-bs-target="#acc-mengikuti">
                    <i class="bi bi-mortarboard me-2"></i> Mengikuti Pelatihan
                    <span class="badge bg-white bg-opacity-25 text-white ms-2">{{ $totalMengikuti }}</span>
                </button>
            </h2>
            <div id="acc-mengikuti" class="accordion-collapse collapse" data-bs-parent="#mainAccordion">
                <div class="accordion-body">
                    <div class="acc-toolbar">
                        <div class="acc-search">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari peserta..." onkeyup="filterTable(this,'tbl-mengikuti')">
                        </div>
                        <a href="{{ route('mengikuti-pelatihan.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Data
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="tbl-styled" id="tbl-mengikuti">
                            <thead><tr>
                                <th class="tbl-no">No</th>
                                <th>Nama Pegawai</th>
                                <th>Program Pelatihan</th>
                                <th style="text-align:center">Aksi</th>
                            </tr></thead>
                            <tbody>
                            @forelse($dataMengikuti as $mp)
                            <tr>
                                <td class="tbl-no">{{ $loop->iteration }}</td>
                                <td><strong>{{ $mp->pegawai->nama ?? '-' }}</strong></td>
                                <td><span class="badge-green">{{ $mp->pelatihan->nama_pelatihan ?? '-' }}</span></td>
                                <td style="text-align:center">
                                    <a href="{{ route('mengikuti-pelatihan.edit', $mp->id) }}" class="act-edit"><i class="bi bi-pencil"></i> Edit</a>
                                    <form action="{{ route('mengikuti-pelatihan.destroy', $mp->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="act-del"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row"><td colspan="4">Belum ada data peserta pelatihan.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ 5. KARTU PEGAWAI ══ --}}
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed acc-kartu-btn" type="button" data-bs-toggle="collapse" data-bs-target="#acc-kartu">
                    <i class="bi bi-person-badge me-2"></i> Kartu Pegawai
                    <span class="badge bg-white bg-opacity-25 text-white ms-2">{{ $totalKartu }}</span>
                </button>
            </h2>
            <div id="acc-kartu" class="accordion-collapse collapse" data-bs-parent="#mainAccordion">
                <div class="accordion-body">
                    <div class="acc-toolbar">
                        <div class="acc-search">
                            <i class="bi bi-search"></i>
                            <input type="text" placeholder="Cari kartu pegawai..." onkeyup="filterTable(this,'tbl-kartu')">
                        </div>
                        <a href="{{ route('kartu-pegawai.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Data
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="tbl-styled" id="tbl-kartu">
                            <thead><tr>
                                <th class="tbl-no">No</th>
                                <th>Nomor Kartu</th>
                                <th>Nama Pegawai</th>
                                <th>Divisi</th>
                                <th>Tanggal Daftar</th>
                                <th style="text-align:center">Aksi</th>
                            </tr></thead>
                            <tbody>
                            @forelse($dataKartu as $k)
                            <tr>
                                <td class="tbl-no">{{ $loop->iteration }}</td>
                                <td><span class="badge-kode">{{ $k->nomor_kartu }}</span></td>
                                <td><strong>{{ $k->pegawai->nama ?? '-' }}</strong></td>
                                <td>{{ $k->pegawai->divisi->nama ?? '-' }}</td>
                                <td><span class="badge-date">📅 {{ \Carbon\Carbon::parse($k->tgl_daftar)->format('d M Y') }}</span></td>
                                <td style="text-align:center">
                                    <a href="{{ route('kartu-pegawai.edit', $k->id) }}" class="act-edit"><i class="bi bi-pencil"></i> Edit</a>
                                    <form action="{{ route('kartu-pegawai.delete', $k->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="act-del"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row"><td colspan="6">Belum ada data kartu pegawai.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- end accordion --}}

    <p class="text-center text-muted mt-4" style="font-size:12px;">
        Sistem Informasi Kepegawaian &copy; {{ date('Y') }}
    </p>

</div>{{-- end main-content --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function filterTable(input, tableId) {
        const filter = input.value.toLowerCase();
        const rows = document.querySelectorAll('#' + tableId + ' tbody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
        });
    }
</script>

</body>
</html>
