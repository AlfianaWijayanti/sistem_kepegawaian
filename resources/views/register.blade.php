<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun - Sistem Kepegawaian</title>
    <!-- Menggunakan Font Poppins agar tampilan teks lebih modern -->
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        /* --- RESET & BASE STYLES --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f4f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        /* --- CONTAINER SPLIT SCREEN --- */
        .register-container {
            display: flex;
            width: 900px;
            max-width: 100%;
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin: 20px;
        }

        /* --- SISI KIRI: BANNER INFORMASI --- */
        .brand-section {
            flex: 1;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #ffffff;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        /* Dekorisasi lingkaran estetik di latar belakang */
        .brand-section::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            top: -50px;
            left: -50px;
        }

        .brand-logo {
            font-size: 50px;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .brand-section h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .brand-section p {
            font-size: 14px;
            color: #e0e6ed;
            font-weight: 300;
            line-height: 1.6;
        }

        /* --- SISI KANAN: FORMULIR INPUT --- */
        .form-section {
            flex: 1.2;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-section h2 {
            font-size: 24px;
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 8px;
        }

        .form-subtitle {
            font-size: 13px;
            color: #777;
            margin-bottom: 30px;
        }

        /* --- GRUP INPUT --- */
        .input-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e1e5eb;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: all 0.3s ease;
        }

        /* Efek Interaktif saat Input Fokus/Diklik */
        .input-group input:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 4px rgba(42, 82, 152, 0.1);
        }

        /* --- TOMBOL AKSI --- */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(30, 60, 114, 0.2);
        }

        /* Efek Interaktif saat Tombol Disorot (Hover) */
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 60, 114, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* --- TENTANG AKUN / LINK LOGIN --- */
        .footer-text {
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-top: 25px;
        }

        .footer-text a {
            color: #2a5298;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .footer-text a:hover {
            text-decoration: underline;
            color: #1e3c72;
        }

        /* --- RESPONSIVE UNTUK LAYAR HP --- */
        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
                width: 100%;
            }
            .brand-section {
                padding: 30px 20px;
            }
            .form-section {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="register-container">
        
        <!-- Sisi Kiri: Visual Sambutan -->
        <div class="brand-section">
            <div class="brand-logo">🧑‍💼</div>
            <h1>Sistem Kepegawaian</h1>
            <p>Silakan daftarkan akun baru Anda untuk mengakses seluruh layanan dan manajemen data kepegawaian.</p>
        </div>

        <!-- Sisi Kanan: Form Input -->
        <div class="form-section">
            <h2>Buat Akun Baru</h2>
            <p class="form-subtitle">Lengkapi formulir di bawah ini dengan data yang valid.</p>

            <form id="registerForm">
    <!-- Input Nama Lengkap -->
    <div class="input-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" placeholder="Masukkan nama lengkap Anda" required autocomplete="off">
    </div>

    <!-- Input Alamat Email -->
    <div class="input-group">
        <label for="email">Alamat Email</label>
        <input type="email" id="email" placeholder="contoh: aryadi@gmail.com" required autocomplete="off">
    </div>

    <!-- Input Kata Sandi -->
    <div class="input-group">
        <label for="password">Kata Sandi</label>
        <input type="password" id="password" placeholder="Minimal 8 karakter" required>
    </div>

    <!-- Tombol Submit -->
    <button type="submit" class="btn-submit" id="btnDaftar">Daftar Sekarang</button>
</form>

<!-- Tambahkan Script Interaktif Ini Tepat di Atas Tag </body> -->
<script>
    document.getElementById('registerForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Mencegah halaman refresh otomatis
        
        const nama = document.getElementById('nama').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const tombol = document.getElementById('btnDaftar');

        // Animasi loading sederhana pada tombol
        tombol.innerText = "Memproses...";
        tombol.style.opacity = "0.7";
        tombol.disabled = true;

        // Simulasi pengiriman data (Interaktif)
        setTimeout(() => {
            alert(`Pendaftaran Berhasil!\n\nHalo ${nama}, akun Anda dengan email ${email} telah terdaftar di Sistem Kepegawaian.`);
            
            // Kembalikan tombol seperti semula
            tombol.innerText = "Daftar Sekarang";
            tombol.style.opacity = "1";
            tombol.disabled = false;
            
            // Opsional: Arahkan ke halaman login setelah sukses
            // window.location.href = "login.html"; 
        }, 1500); // Menunggu 1.5 detik seolah-olah sedang memproses data
    });
</script>


            <!-- Teks Pindah ke Login -->
            <!-- KODE BARU (Menggunakan Route Laravel) -->
<p class="footer-text">
    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
</p>

        </div>

    </div>

</body>
</html>
