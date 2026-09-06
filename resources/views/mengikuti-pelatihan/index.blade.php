<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mengikuti Pelatihan</title>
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

        /* Card Utama */
        .dashboard-card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
            border: 1px solid #e5e7eb;
            padding: 30px;
        }

        /* Header Atas */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header-icon {
            width: 40px;
            height: 40px;
            background-color: #f0fdf4;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }
        .title-sub {
            font-size: 13px;
            color: #9ca3af;
            margin-top: 2px;
        }
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            transition: background-color 0.2s;
            white-space: nowrap;
        }
        .btn-tambah:hover {
            background-color: #1d4ed8;
        }

        /* Pencarian */
        .search-container {
            margin-bottom: 24px;
            position: relative;
        }
        .search-input {
            width: 100%;
            padding: 12px 16px 12px 40px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            color: #1f2937;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        /* Tabel */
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
        th {
            background-color: #2b5c9e;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            padding: 14px 20px;
            text-align: center;
        }
        th:nth-child(1) { text-align: center; width: 6%; }
        th:nth-child(2) { text-align: left; }
        th:nth-child(3) { text-align: left; }
        th:nth-child(4) { text-align: center; }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            color: #374151;
            background-color: #ffffff;
            vertical-align: middle;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:nth-child(even) td {
            background-color: #fafafa;
        }
        .text-center { text-align: center; }

        /* Badge Pelatihan */
        .badge-pelatihan {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background-color: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 13px;
            font-weight: 500;
        }

        /* Nama Pegawai */
        .emp-name {
            font-weight: 500;
            color: #111827;
        }

        /* Tombol Aksi */
        .action-links {
            display: flex;
            justify-content: center;
            gap: 12px;
            align-items: center;
        }
        .link-edit {
            color: #d97706;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
        }
        .link-edit:hover { text-decoration: underline; }

        .link-hapus {
            color: #dc2626;
            font-weight: 500;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
        }
        .link-hapus:hover { text-decoration: underline; }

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

            <!-- Header: Judul & Tombol Tambah -->
            <div class="header-top">
                <div class="header-left">
                    <div class="header-icon">🎓</div>
                    <div>
                        <h1 class="title">Data Mengikuti Pelatihan</h1>
                        <p class="title-sub">Daftar pegawai yang terdaftar dalam program pelatihan</p>
                    </div>
                </div>
                <a href="{{ route('mengikuti-pelatihan.create') }}" class="btn-tambah">
                    + Tambah Data
                </a>
            </div>

            <!-- Pencarian Live -->
            <div class="search-container">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" class="search-input" placeholder="Cari berdasarkan nama pegawai atau nama pelatihan...">
            </div>

            <!-- Tabel -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>Pelatihan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pelatihanTableBody">

                        @forelse ($mp as $m)
                        <tr class="pelatihan-row">
                            <td class="text-center row-number">{{ $loop->iteration }}</td>
                            <td>
                                <span class="emp-name text-search">{{ $m->pegawai->nama }}</span>
                            </td>
                            <td class="text-search">
                                <span class="badge-pelatihan">
                                    🎯 {{ $m->pelatihan->nama_pelatihan }}
                                </span>
                            </td>
                            <td>
                                <div class="action-links">
                                    <a href="{{ route('mengikuti-pelatihan.edit', $m->id) }}" class="link-edit">Edit</a>

                                    <form action="{{ route('mengikuti-pelatihan.destroy', $m->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <span>🎓</span>
                                    Belum ada data pegawai yang mengikuti pelatihan.
                                </div>
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('.pelatihan-row');
            let visibleCount = 0;

            rows.forEach(function (row) {
                let textToSearch = row.innerText.toLowerCase();
                if (textToSearch.includes(filter)) {
                    row.style.display = '';
                    visibleCount++;
                    row.querySelector('.row-number').innerText = visibleCount;
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>

</body>
</html>
