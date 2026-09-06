<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Divisi</title>
    <link href="https://googleapis.com" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            padding: 50px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* ── Card Utama ── */
        .dashboard-card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }

        /* ── Top Bar ── */
        .top-bar {
            background: linear-gradient(135deg, #1e40af 0%, #2b5c9e 100%);
            padding: 20px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .top-bar-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .top-bar-title {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
        }
        .top-bar-sub {
            font-size: 12px;
            color: rgba(255,255,255,0.65);
            margin-top: 2px;
        }
        .top-bar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ── Tombol Tambah ── */
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background-color: #ffffff;
            color: #1e40af;
            text-decoration: none;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 8px;
            transition: all 0.2s;
            border: none;
            white-space: nowrap;
        }
        .btn-tambah:hover {
            background-color: #eff6ff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .btn-tambah svg {
            width: 15px;
            height: 15px;
        }

        /* ── Tombol Logout ── */
        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background-color: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1.5px solid rgba(239, 68, 68, 0.4);
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
            white-space: nowrap;
        }
        .btn-logout:hover {
            background-color: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }
        .btn-logout svg {
            width: 15px;
            height: 15px;
        }

        /* ── Body Card ── */
        .card-body {
            padding: 28px;
        }

        /* ── Pencarian ── */
        .search-container {
            margin-bottom: 20px;
            position: relative;
        }
        .search-input {
            width: 100%;
            padding: 11px 16px 11px 40px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            color: #1f2937;
            background-color: #f9fafb;
            outline: none;
            transition: border-color 0.2s;
            font-family: inherit;
        }
        .search-input:focus {
            border-color: #2563eb;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 14px;
        }

        /* ── Tabel ── */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        thead tr {
            background-color: #2b5c9e;
        }
        th {
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            padding: 13px 20px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        th:first-child { width: 18%; }
        th:last-child  { width: 20%; text-align: center; }

        td {
            padding: 15px 20px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            color: #374151;
            background-color: #ffffff;
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:nth-child(even) td { background-color: #fafafa; }

        /* Badge Kode */
        .badge-kode {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* Nama Divisi */
        .divisi-name {
            font-weight: 500;
            color: #111827;
        }

        /* Tombol Aksi dengan SVG Icon */
        .action-group {
            display: flex;
            justify-content: center;
            gap: 8px;
            align-items: center;
        }

        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #fffbeb;
            color: #b45309;
            border: 1.5px solid #fde68a;
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
            font-family: inherit;
            cursor: pointer;
        }
        .btn-edit:hover {
            background-color: #fde68a;
            border-color: #f59e0b;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(245, 158, 11, 0.25);
        }
        .btn-edit svg { width: 13px; height: 13px; }

        .btn-hapus {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #fff1f2;
            color: #be123c;
            border: 1.5px solid #fecdd3;
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
            cursor: pointer;
            font-family: inherit;
            background-clip: padding-box;
        }
        .btn-hapus:hover {
            background-color: #fecdd3;
            border-color: #fb7185;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(190, 18, 60, 0.2);
        }
        .btn-hapus svg { width: 13px; height: 13px; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: #9ca3af;
            font-size: 14px;
        }
        .empty-state span {
            font-size: 36px;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="dashboard-card">

        <!-- ═══ Top Bar ═══ -->
        <div class="top-bar">
            <div class="top-bar-left">
                <div class="top-bar-icon">�</div>
                <div>
                    <div class="top-bar-title">Data Divisi</div>
                    <div class="top-bar-sub">Kelola struktur divisi perusahaan</div>
                </div>
            </div>
            <div class="top-bar-actions">
                <!-- Tombol Tambah Divisi -->
                <a href="{{ route('divisi.create') }}" class="btn-tambah">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Tambah Divisi
                </a>

                <!-- Tombol Logout -->
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M18 12H9m0 0l3-3m-3 3l3 3"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- ═══ Body ═══ -->
        <div class="card-body">

            <!-- Pencarian -->
            <div class="search-container">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" class="search-input" placeholder="Cari berdasarkan kode atau nama divisi...">
            </div>

            <!-- Tabel -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="divisiTableBody">

                        @forelse($divisi as $row)
                        <tr class="divisi-row">
                            <td>
                                <span class="badge-kode text-search">{{ $row->kode }}</span>
                            </td>
                            <td>
                                <span class="divisi-name text-search">{{ $row->nama }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('divisi.edit', $row->id) }}" class="btn-edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                                        </svg>
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('divisi.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <span>🏢</span>
                                    Data divisi belum tersedia.
                                </div>
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('.divisi-row');

        rows.forEach(function (row) {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>

</body>
</html>
