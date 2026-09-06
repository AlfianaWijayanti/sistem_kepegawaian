<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Divisi</title>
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

        /* ── Card Utama ── */
        .form-card {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid #edf2f7;
            width: 100%;
            max-width: 480px;
            overflow: hidden;
        }

        /* ── Header Card ── */
        .card-header {
            background: linear-gradient(135deg, #1e40af 0%, #2b5c9e 100%);
            padding: 24px 32px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .card-icon {
            width: 44px;
            height: 44px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .card-header-text .title {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
        }
        .card-header-text .subtitle {
            font-size: 12px;
            color: rgba(255,255,255,0.65);
            margin-top: 2px;
        }

        /* ── Body Form ── */
        .card-body {
            padding: 32px;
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
            background-color: #f8fafc;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
            font-family: inherit;
        }
        .form-input:focus {
            border-color: #2563eb;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }
        .field-hint {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 6px;
        }

        /* Error */
        .text-danger {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .text-danger::before {
            content: '⚠';
        }

        /* ── Tombol Aksi ── */
        .action-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-simpan {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }
        .btn-simpan:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        .btn-simpan svg { width: 14px; height: 14px; }

        .btn-batal {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background-color: #f8fafc;
            color: #64748b;
            text-decoration: none;
            padding: 11px 22px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            border: 1.5px solid #e2e8f0;
            transition: all 0.2s;
        }
        .btn-batal:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
        }
        .btn-batal svg { width: 14px; height: 14px; }
    </style>
</head>
<body>

    <div class="form-card">

        <!-- Header -->
        <div class="card-header">
            <div class="card-icon">🏢</div>
            <div class="card-header-text">
                <div class="title">Tambah Divisi</div>
                <div class="subtitle">Daftarkan divisi baru ke dalam sistem</div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="card-body">
            <form action="{{ route('divisi.store') }}" method="POST">
                @csrf

                <!-- Kode Divisi -->
                <div class="form-group">
                    <label class="form-label" for="kode">
                        Kode Divisi <span>*</span>
                    </label>
                    <input
                        type="text"
                        id="kode"
                        name="kode"
                        class="form-input"
                        value="{{ old('kode') }}"
                        placeholder="Contoh: DIV-01"
                        required
                        autocomplete="off"
                    >
                    <p class="field-hint">Kode unik untuk mengidentifikasi divisi.</p>
                    @error('kode')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nama Divisi -->
                <div class="form-group">
                    <label class="form-label" for="nama">
                        Nama Divisi <span>*</span>
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-input"
                        value="{{ old('nama') }}"
                        placeholder="Contoh: IT, Human Resources, Logistik"
                        required
                        autocomplete="off"
                    >
                    <p class="field-hint">Nama lengkap divisi sesuai struktur organisasi.</p>
                    @error('nama')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="action-group">
                    <a href="{{ route('divisi.index') }}" class="btn-batal">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/>
                        </svg>
                        Batal
                    </a>
                    <button type="submit" class="btn-simpan">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>

    </div>

</body>
</html>
