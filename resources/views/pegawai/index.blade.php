<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai</title>
    <!-- Google Fonts Inter agar font terlihat bersih dan profesional -->
    <link href="https://googleapis.com" rel="stylesheet">
    
    <style>
        /* Base Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Abu-abu terang sesuai gambar */
            color: #1f2937;
            padding: 50px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Card Container Utama */
        .dashboard-card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e5e7eb;
            padding: 30px;
        }

        /* Top Header (Judul & Tombol Tambah) */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            background-color: #2563eb; /* Warna tombol tambah biru */
            color: #ffffff;
            text-decoration: none;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            transition: background-color 0.2s;
        }
        .btn-tambah:hover {
            background-color: #1d4ed8;
        }

        /* Input Pencarian */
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

        /* Desain Tabel */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        
        /* Header Tabel Biru Gelap Berdasarkan Gambar */
        th {
            background-color: #2b5c9e; /* Warna biru */
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            padding: 14px 20px;
            text-align: center;
        }
        th:first-child { text-align: center; width: 8%; }
        th:nth-child(2) { text-align: left; }
        th:nth-child(3) { text-align: left; }
        th:nth-child(4) { text-align: center; }
        th:last-child { text-align: center; }

        /* Isi Baris Tabel */
        td {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            color: #374151;
            background-color: #ffffff;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:nth-child(even) td {
            background-color: #fafafa;
        }

        /* Mengatur posisi text kolom agar seimbang */
        .text-center { text-align: center; }
        .emp-name { font-weight: 500; }

        /* Tombol Aksi Teks (Edit & Hapus) */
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
        }
        .link-edit:hover { text-decoration: underline; }
        
        .link-hapus {
            color: #dc2626;
            text-decoration: none;
            font-weight: 500;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: inherit;
        }
        .link-hapus:hover { text-decoration: underline; }

        /* Pagination Kanan Bawah */
        .pagination-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }
        .pagination-box {
            display: flex;
            gap: 4px;
        }
        .page-num {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            font-size: 13px;
            font-weight: 500;
            border-radius: 4px;
            text-decoration: none;
            color: #374151;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
        }
        .page-num.active {
            background-color: #2b5c9e;
            color: #ffffff;
            border-color: #2b5c9e;
        }
        .page-num:hover:not(.active) {
            background-color: #e5e7eb;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Wadah Utama Kotak Dashboard -->
        <div class="dashboard-card">
            
            <!-- Bagian Atas: Judul Halaman & Tombol Tambah -->
            <div class="header-top">
                <h1 class="title">Data Pegawai</h1>
                <a href="{{ route('pegawai.create') }}" class="btn-tambah">
                    + Tambah Pegawai
                </a>
            </div>

            <!-- Kolom Pencarian (Sekarang sudah Aktif & Responsif) -->
            <div class="search-container">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" class="search-input" placeholder="Cari berdasarkan nama, jabatan, atau divisi...">
            </div>

            <!-- Bungkus Tabel Berwarna Biru -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="text-align: center; width: 8%;">No</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="employeeTableBody">
                        
                        @foreach($pegawai as $p)
                        <tr class="employee-row">
                            <td class="text-center row-number">{{ $loop->iteration }}</td>
                            <td><div class="emp-name text-search">{{ $p->nama }}</div></td>
                            <td class="text-search">{{ $p->jabatan }}</td>
                            <td class="text-center text-search">{{ $p->divisi->nama ?? '-' }}</td>
                            <td>
                                <div class="action-links">
                                    <a href="{{ route('pegawai.edit', $p->id) }}" class="link-edit">Edit</a>
                                    
                                    <form action="{{ route('pegawai.delete', $p->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <!-- Tombol Halaman (Pagination) -->
            <div class="pagination-container">
                <div class="pagination-box">
                    <a href="#" class="page-num active">1</a>
                    <a href="#" class="page-num">2</a>
                    <a href="#" class="page-num">3</a>
                </div>
            </div>

        </div>

    </div>

    <!-- Script JavaScript untuk Fitur Live Search Tanpa Reload -->
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('.employee-row');
            let visibleCount = 0;

            rows.forEach(function(row) {
                // Mengambil semua teks dari kolom Nama, Jabatan, dan Divisi di dalam baris ini
                let textToSearch = row.innerText.toLowerCase();

                if (textToSearch.includes(filter)) {
                    row.style.display = '';
                    visibleCount++;
                    // Mengatur ulang nomor urut agar tetap berurutan (1, 2, 3...) saat disaring
                    row.querySelector('.row-number').innerText = visibleCount;
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
