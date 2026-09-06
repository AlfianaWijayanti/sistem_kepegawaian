<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pelatihan Pegawai</title>
    <link href="https://googleapis.com" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Card Utama */
        .form-card {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid #edf2f7;
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        /* Header Card */
        .card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
        }
        .card-icon {
            width: 44px;
            height: 44px;
            background-color: #fefce8;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .subtitle {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 2px;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }
        .form-label span {
            color: #ef4444;
            margin-left: 2px;
        }
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            appearance: none;
            -webkit-appearance: none;
        }
        .form-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }
        select.form-input {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
        }
        .field-hint {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 6px;
        }

        /* Tombol Aksi */
        .action-group {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            border-top: 1px solid #f1f5f9;
            padding-top: 24px;
        }
        .btn-update {
            background-color: #d97706;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-update:hover {
            background-color: #b45309;
        }
        .btn-batal {
            display: inline-flex;
            align-items: center;
            background-color: #ffffff;
            color: #64748b;
            text-decoration: none;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: background-color 0.2s;
        }
        .btn-batal:hover {
            background-color: #f8fafc;
        }
    </style>
</head>
<body>

    <div class="form-card">

        <!-- Header -->
        <div class="card-header">
            <div class="card-icon">✏️</div>
            <div>
                <h1 class="title">Edit Data Pelatihan</h1>
                <p class="subtitle">Perbarui data pelatihan pegawai di bawah ini</p>
            </div>
        </div>

        <form action="{{ route('mengikuti-pelatihan.update', $mengikuti_pelatihan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Pilih Pegawai -->
            <div class="form-group">
                <label class="form-label" for="pegawai_id">
                    Pegawai <span>*</span>
                </label>
                <select id="pegawai_id" name="pegawai_id" class="form-input" required>
                    <option value="">-- Pilih Pegawai --</option>
                    @foreach($pegawai as $p)
                        <option value="{{ $p->id }}" {{ $p->id == $mengikuti_pelatihan->pegawai_id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
                <p class="field-hint">Pilih pegawai yang mengikuti pelatihan ini.</p>
            </div>

            <!-- Pilih Pelatihan -->
            <div class="form-group">
                <label class="form-label" for="pelatihan_id">
                    Program Pelatihan <span>*</span>
                </label>
                <select id="pelatihan_id" name="pelatihan_id" class="form-input" required>
                    <option value="">-- Pilih Pelatihan --</option>
                    @foreach($pelatihan as $m)
                        <option value="{{ $m->id }}" {{ $m->id == $mengikuti_pelatihan->pelatihan_id ? 'selected' : '' }}>
                            {{ $m->nama_pelatihan }}
                        </option>
                    @endforeach
                </select>
                <p class="field-hint">Pilih program pelatihan yang akan diikuti.</p>
            </div>

            <!-- Tombol Aksi -->
            <div class="action-group">
                <a href="{{ route('mengikuti-pelatihan.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-update">Simpan Perubahan</button>
            </div>

        </form>
    </div>

</body>
</html>
