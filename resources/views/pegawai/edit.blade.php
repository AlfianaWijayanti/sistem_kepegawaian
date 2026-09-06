<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pegawai</title>
    <!-- Google Fonts Inter untuk tampilan premium -->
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
            background-color: #f3f4f6; /* Abu-abu terang senada dengan halaman utama */
            color: #1f2937;
            padding: 50px 20px;
        }
        .container {
            max-width: 550px; /* Ukuran kotak form yang ideal */
            margin: 0 auto;
        }

        /* Card Form Container */
        .form-card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e5e7eb;
            padding: 35px;
        }

        /* Judul Halaman */
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 24px;
            border-b: 2px solid #f3f4f6;
            padding-bottom: 12px;
        }

        /* Label Form */
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 6px;
        }

        /* Kelompok Input */
        .form-group {
            margin-bottom: 20px;
        }

        /* Input Teks & Select Box */
        .form-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            color: #1f2937;
            background-color: #ffffff;
            outline: none;
            transition: all 0.2s;
        }
        .form-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Tombol Aksi */
        .action-group {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }
        .btn-update {
            background-color: #2563eb; /* Biru modern senada dengan tombol utama */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-update:hover {
            background-color: #1d4ed8;
        }
        .btn-batal {
            background-color: #f3f4f6;
            color: #4b5563;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 6px;
            text-align: center;
            border: 1px solid #e5e7eb;
            transition: background-color 0.2s;
        }
        .btn-batal:hover {
            background-color: #e5e7eb;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Wadah Utama Formulir -->
        <div class="form-card">
            <h1 class="title">Edit Data Pegawai</h1>
            
            <!-- Pastikan form action dan method PUT/POST bawaan Laravel Anda tetap terjaga -->
            <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Field Nama -->
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Pegawai</label>
                    <input type="text" id="nama" name="nama" class="form-input" value="{{ $pegawai->nama }}" required autocomplete="off">
                </div>

                <!-- Field Jabatan -->
                <div class="form-group">
                    <label class="form-label" for="jabatan">Jabatan</label>
                    <input type="text" id="jabatan" name="jabatan" class="form-input" value="{{ $pegawai->jabatan }}" required autocomplete="off">
                </div>

                <!-- Field Divisi -->
                <div class="form-group">
                    <label class="form-label" for="divisi_id">Divisi</label>
                    <select id="divisi_id" name="divisi_id" class="form-input" required>
                        <!-- Melakukan looping list divisi dari database Anda -->
                        @foreach($divisi as $d)
                            <option value="{{ $d->id }}" {{ $pegawai->divisi_id == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol Batal & Update Sejajar di Kanan -->
                <div class="action-group">
                    <a href="{{ route('pegawai.index') }}" class="btn-batal">Batal</a>
                    <button type="submit" class="btn-update">Update Data</button>
                </div>

            </form>
        </div>

    </div>

</body>
</html>