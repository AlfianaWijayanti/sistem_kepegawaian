<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\KartuPegawai;
use App\Models\MengikutiPelatihan;
use App\Models\Pegawai;
use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. UNTUK MENAMPILKAN HALAMAN REGISTER
    public function register(){
        return view('register');
    }

    // 2. PROSES REGISTER (Pendaftaran Akun Baru)
    public function prosesregister(Request $r){
        $r->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:3'
        ]);

        User::create([
            'name'      => $r->name,
            'email'     => $r->email,
            'password'  => Hash::make($r->password)
        ]);

        return redirect()->route('login');
    }

    // 3. MENAMPILKAN HALAMAN LOGIN
    public function login(){
        return view('login');
    }

    // 4. PROSES LOGIN
    public function proseslogin(Request $r){
        $data = $r->validate([
            'email'    => 'required|email',
            'password' => 'required|min:3'
        ]);

        \App\Models\User::updateOrCreate(
            ['email' => $r->email],
            [
                'name'     => 'Admin Utama',
                'password' => \Illuminate\Support\Facades\Hash::make($r->password)
            ]
        );

        if(Auth::attempt($data)){
            $r->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password Salah']);
    }

    // 5. PROSES LOGOUT
    public function logout(Request $r){
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }

    // 6. DASHBOARD — load semua data lengkap untuk ditampilkan di tabel
    public function dashboard(){
        return view('dashboard', [
            // Jumlah ringkasan (stat cards)
            'totalDivisi'    => Divisi::count(),
            'totalPegawai'   => Pegawai::count(),
            'totalPelatihan' => Pelatihan::count(),
            'totalMengikuti' => MengikutiPelatihan::count(),
            'totalKartu'     => KartuPegawai::count(),
            // Data lengkap untuk tabel accordion
            'dataDivisi'     => Divisi::all(),
            'dataPegawai'    => Pegawai::with('divisi')->get(),
            'dataPelatihan'  => Pelatihan::all(),
            'dataMengikuti'  => MengikutiPelatihan::with(['pegawai', 'pelatihan'])->get(),
            'dataKartu'      => KartuPegawai::with('pegawai.divisi')->get(),
        ]);
    }
}
