<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Divisi</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 450px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .card-header {
            background-color: #d97706; /* Warna Oranye Khas Edit */
            color: white;
            padding: 20px;
            text-align: center;
        }
        .card-header h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }
        form {
            padding: 24px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4b5563;
            font-size: 0.9rem;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 0.95rem;
        }
        input:focus {
            outline: none;
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1);
        }
        .text-danger {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 4px;
        }
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            text-align: center;
            flex: 1;
        }
        .btn-submit {
            background-color: #d97706;
            color: white;
        }
        .btn-submit:hover {
            background-color: #b45309;
        }
        .btn-batal {
            background-color: #e5e7eb;
            color: #4b5563;
        }
        .btn-batal:hover {
            background-color: #d1d5db;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card-header">
        <h2>Form Ubah Divisi</h2>
    </div>

    <!-- Mengirim data update berdasarkan ID divisi -->
    <form action="{{ route('divisi.update', $divisi->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Wajib ada untuk proses Update data Laravel --}}
        
        <!-- Input Kode -->
        <div class="form-group">
            <label>Kode Divisi</label>
            <input type="text" name="kode" value="{{ old('kode', $divisi->kode) }}" required autocomplete="off">
            @error('kode')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Input Nama -->
        <div class="form-group">
            <label>Nama Divisi</label>
            <input type="text" name="nama" value="{{ old('nama', $divisi->nama) }}" required autocomplete="off">
            @error('nama')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="btn-group">
            <button type="submit" class="btn btn-submit">Update Data</button>
            <a href="{{ route('divisi.index') }}" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
