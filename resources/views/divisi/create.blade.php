<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Divisi</title>
    <style>
        /* Gaya Tampilan Formulir */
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
            background-color: #2563eb;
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
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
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
            background-color: #2563eb;
            color: white;
        }
        .btn-submit:hover {
            background-color: #1d4ed8;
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
        <h2>Form Tambah Divisi</h2>
    </div>

    <!-- Jalur kirim data ke sistem Laravel -->
    <form action="{{ route('divisi.store') }}" method="POST">
        @csrf
        
        <!-- Input Kode -->
        <div class="form-group">
            <label>Kode Divisi</label>
            <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: D06" required autocomplete="off">
            @error('kode')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Input Nama -->
        <div class="form-group">
            <label>Nama Divisi</label>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: LOGISTIK" required autocomplete="off">
            @error('nama')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="btn-group">
            <button type="submit" class="btn btn-submit">Simpan</button>
            <a href="{{ route('divisi.index') }}" class="btn btn-batal">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
