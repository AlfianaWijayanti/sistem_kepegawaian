<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kartu Pegawai</title>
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
            max-width: 1000px;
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
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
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
            margin-bottom: 20px;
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
        th:nth-child(2),
        th:nth-child(3),
        th:nth-child(4) {
            text-align: left;
        }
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
        .text-center { text-align: center; }

        /* Badge Nomor Kartu */
        .badge-nomor {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Badge Tanggal */
        .badge-tanggal {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #6b7280;
            font-size: 13px;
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
            text-decoration: none;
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
            padding: 40px 20px;
            color: #9ca3af;
            font-size: 14px;
        }
        .empty-state span {
            font-size: 32px;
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
                <h1 class="title">Data Kartu Pegawai</h1>
                <a href="{{ route('kartu-pegawai.create') }}" class="btn-tambah">
                    + Tambah Kartu Pegawai
                </a>
            </div>

            <!-- Pencarian Live -->
            <div class="search-container">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" class="search-input" placeholder="Cari berdasarkan nomor kartu, nama pegawai, atau divisi...">
            </div>

            <!-- Tabel -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 6%;">No</th>
                            <th>Nomor Kartu</th>
                            <th>Pegawai</th>
                            <th>Divisi</th>
                            <th>Tanggal Daftar</th>
                            <th style="width: 12%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kartuTableBody">

                        @forelse($kartu as $sk)
                        <tr class="kartu-row">
                            <td class="text-center row-number">{{ $loop->iteration }}</td>
                            <td class="text-search">
                                <span class="badge-nomor">{{ $sk->nomor_kartu }}</span>
                            </td>
                            <td class="text-search">{{ $sk->pegawai->nama }}</td>
                            <td class="text-search">{{ $sk->pegawai->divisi->nama }}</td>
                            <td>
                                <span class="badge-tanggal">
                                    📅 {{ \Carbon\Carbon::parse($sk->tgl_daftar)->format('d M Y') }}
                                </span>
                            </td>
                            <td>
                                <div class="action-links">
                                    <a href="{{ route('kartu-pegawai.edit', $sk->id) }}" class="link-edit">Edit</a>

                                    <form action="{{ route('kartu-pegawai.delete', $sk->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <span>🪪</span>
                                    Belum ada data kartu pegawai.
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
            let rows = document.querySelectorAll('.kartu-row');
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
