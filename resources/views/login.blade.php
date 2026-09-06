<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Kepegawaian</title>
    <link href="https://googleapis.com" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* ── Wrapper Utama ── */
        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 860px;
            min-height: 520px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        /* ══════════════════════════════════
           SISI KIRI — Panel Biru
        ══════════════════════════════════ */
        .panel-left {
            width: 42%;
            background: linear-gradient(160deg, #1e40af 0%, #2b5c9e 50%, #1d4ed8 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px 36px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Lingkaran dekoratif */
        .panel-left::before {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            top: -80px;
            left: -80px;
        }
        .panel-left::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -60px;
            right: -60px;
        }

        .panel-logo {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .panel-left h1 {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.3;
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .panel-left p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.7;
            margin-bottom: 36px;
            position: relative;
            z-index: 1;
        }

        .btn-signup-link {
            display: inline-block;
            background-color: transparent;
            color: #ffffff;
            border: 1.5px solid rgba(255,255,255,0.6);
            padding: 10px 28px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.4px;
            transition: all 0.25s;
            position: relative;
            z-index: 1;
        }
        .btn-signup-link:hover {
            background-color: #ffffff;
            color: #1e40af;
            border-color: #ffffff;
        }

        /* Divider teks kecil */
        .panel-divider {
            font-size: 11px;
            color: rgba(255,255,255,0.45);
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        /* ══════════════════════════════════
           SISI KANAN — Form Login
        ══════════════════════════════════ */
        .panel-right {
            width: 58%;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 52px 48px;
        }

        .form-eyebrow {
            font-size: 12px;
            font-weight: 600;
            color: #2563eb;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .form-title {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .form-subtitle {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 32px;
        }

        /* Error */
        .error-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #fef2f2;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
        }
        .error-box::before {
            content: '⚠';
            font-size: 14px;
        }

        /* Input Group */
        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 7px;
        }
        .input-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            color: #94a3b8;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: 12px 16px 12px 40px;
            border: 1px solid #e2e8f0;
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

        /* Lupa password */
        .forgot-link {
            display: block;
            text-align: right;
            font-size: 12px;
            color: #64748b;
            text-decoration: none;
            margin-top: 6px;
            transition: color 0.2s;
        }
        .forgot-link:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        /* Tombol Submit */
        .btn-signin {
            width: 100%;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 13px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.3px;
            margin-top: 24px;
            transition: background-color 0.2s, transform 0.1s;
        }
        .btn-signin:hover {
            background-color: #1d4ed8;
        }
        .btn-signin:active {
            transform: scale(0.99);
        }

        /* Garis bawah */
        .form-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #94a3b8;
        }
        .form-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            .login-wrapper {
                flex-direction: column;
                border-radius: 16px;
            }
            .panel-left {
                width: 100%;
                padding: 36px 24px;
                min-height: unset;
            }
            .panel-right {
                width: 100%;
                padding: 36px 24px;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">

        <!-- ═══ SISI KIRI — Branding ═══ -->
        <div class="panel-left">
            <div class="panel-logo">🏢</div>
            <h1>Sistem Informasi<br>Kepegawaian</h1>
            <p>Platform terpadu untuk mengelola data pegawai, divisi, pelatihan, dan kartu identitas karyawan.</p>
            <p class="panel-divider">Belum punya akun?</p>
            <a href="{{ route('register') }}" class="btn-signup-link">Daftar Sekarang</a>
        </div>

        <!-- ═══ SISI KANAN — Form Login ═══ -->
        <div class="panel-right">
            <p class="form-eyebrow">Selamat Datang</p>
            <h2 class="form-title">Masuk ke Akun Anda</h2>
            <p class="form-subtitle">Masukkan email dan password untuk melanjutkan.</p>

            @if($errors->any())
                <div class="error-box">
                    {{ $errors->first('email') }}
                </div>
            @endif

            <form action="{{ route('proses.login') }}" method="POST">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="contoh@email.com"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Masukkan kata sandi"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                    <a href="#" class="forgot-link">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="btn-signin">Masuk</button>
            </form>

            <p class="form-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </div>

    </div>

</body>
</html>
