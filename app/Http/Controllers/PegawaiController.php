<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Divisi; // Pastikan model Divisi sudah di-import di sini
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(){
        $pegawai = Pegawai::with('divisi')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    public function create(){
        $divisi = Divisi::all();
        return view('pegawai.create', compact('divisi')); 
    }

    public function store(Request $r){
        $r->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'divisi_id' => 'required|exists:divisis,id' 
        ]);

        Pegawai::create($r->all());
        return redirect()->route('pegawai.index');
    }

    public function edit (Pegawai $pegawai){
        $divisi=Divisi::all();

        return view('pegawai.edit',compact('divisi','pegawai'));
    }
    public function update(Request $r, Pegawai $pegawai){
        // 1. Perbaiki validasi agar membaca 'divisi_id'
        $r->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'divisi_id' => 'required|exists:divisis,id'
        ]);

        // 2. Masukkan data baru secara manual ke objek pegawai
        $pegawai->nama = $r->nama;
        $pegawai->jabatan = $r->jabatan;
        $pegawai->divisi_id = $r->divisi_id;

        // 3. Simpan permanen perubahan ke database
        $pegawai->save();

        // 4. Kembalikan ke halaman daftar utama pegawai
        return redirect()->route('pegawai.index')
            ->with('success', 'Data berhasil dirubah');
    }
    public function delete(Pegawai $pegawai){
        $pegawai->delete();
        return redirect()->route('pegawai.index');
    }
    
    }

