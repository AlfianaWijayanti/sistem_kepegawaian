<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Divisi</title>
    <style>
        /* Gaya Dasar Halaman */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }

        /* Wadah Konten Utama */
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        /* Header Atas */
        .card-header {
            background-color: #2563eb;
            color: white;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        /* Tombol Tambah Data */
        .btn-tambah {
            background-color: #ffffff;
            color: #2563eb;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 0.875rem;
            transition: background 0.2s;
        }

        .btn-tambah:hover {
            background-color: #f3f4f6;
        }

        /* Desain Tabel Data */
        .table-responsive {
            padding: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #f9fafb;
            color: #4b5563;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 16px;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.95rem;
        }

        tr:hover {
            background-color: #f9fafb;
        }

        /* Kolom Kode Tebal */
        .kode-text {
            font-weight: bold;
            color: #4b5563;
        }

        /* Pembungkus Tombol Aksi */
        .action-group {
            display: flex;
            gap: 8px;
        }

        /* Desain Tombol Aksi */
        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            display: inline-block;
        }

        .btn-edit {
            background-color: #fef3c7;
            color: #d97706;
        }

        .btn-edit:hover {
            background-color: #fde68a;
        }

        .btn-hapus {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .btn-hapus:hover {
            background-color: #fca5a5;
        }

        form {
            margin: 0;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Bagian Kepala Konten -->
    <div class="card-header">
        <h2>Data Divisi</h2>
        <a href="{{ route('divisi.create') }}" class="btn-tambah">+ Tambah Divisi</a>
    </div>
    
    <!-- Bagian Tabel Data -->
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Kode</th>
                    <th>Nama Divisi</th>
                    <th style="width: 25%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($divisi as $row)
                    <tr>
                        <td class="kode-text">{{ $row->kode }}</td>
                        <td>{{ $row->nama }}</td>
                        <td>
                            <div class="action-group">
                                <!-- Tombol Edit -->
                                <a href="{{ route('divisi.edit', $row->id) }}" class="btn-action btn-edit">Edit</a>
                                
                                <!-- Tombol Hapus -->
                                <form action="{{ route('divisi.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #9ca3af; padding: 32px;">Data divisi belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
