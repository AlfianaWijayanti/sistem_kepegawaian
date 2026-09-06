<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\KartuPegawai;

class KartuPegawaiController extends Controller
{
    // FUNGSI UTAMA UNTUK MENAMPILKAN TABEL DAFTAR KARTU (Halaman 3)
    public function index()
    {
        $kartu = KartuPegawai::with('pegawai.divisi')->get();
        return view('kartu-pegawai.index', compact('kartu'));
    }

    // MENAMPILKAN HALAMAN FORM CREATE (Halaman 4)
    public function create()
    {
        $pegawai = Pegawai::with('divisi')
            ->whereDoesntHave('kartuPegawai')
            ->get();

        return view('kartu-pegawai.create', compact('pegawai'));
    }

    // FUNGSI UNTUK MENYIMPAN DATA BARU DARI FORM (Halaman 6)
    public function store(Request $request)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawais,id',
            'tgl_daftar' => 'required|date',
        ]);

        $pegawai = Pegawai::findOrFail($request->pegawai_id);

        KartuPegawai::create([
            'pegawai_id'  => $pegawai->id,
            'tgl_daftar'  => $request->tgl_daftar,
            'nomor_kartu' => $this->generateNomorKartu($pegawai),
        ]);

        return redirect()
            ->route('kartu-pegawai.index')
            ->with('success', 'Kartu Pegawai berhasil ditambahkan');
    }

    // FUNGSI PEMBANTU UNTUK GENERATE NOMOR RANDOM (Halaman 5)
    private function generateNomorKartu(Pegawai $pegawai)
    {
        $kode = $pegawai->divisi->kode;
        do {
            $acak = str_pad(
                rand(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );
            $nomor = $kode . '-' . $acak;
        } while (
            KartuPegawai::where('nomor_kartu', $nomor)->exists()
        );
        
        return $nomor;
    }

          // Fungsi Edit Kartu
    public function edit($id)
    {
        $kartu_pegawai = KartuPegawai::with('pegawai.divisi')->findOrFail($id);
        return view('kartu-pegawai.edit', compact('kartu_pegawai'));
    }

    // Fungsi Proses Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'tgl_daftar' => 'required|date',
        ]);

        $kartu_pegawai = KartuPegawai::findOrFail($id);
        $kartu_pegawai->update([
            'tgl_daftar' => $request->tgl_daftar,
        ]);

        return redirect()
            ->route('kartu-pegawai.index')
            ->with('success', 'Kartu Pegawai berhasil diupdate');
    }

    // Fungsi Hapus Data Kartu
    public function delete($id)
    {
        $kartu_pegawai = KartuPegawai::findOrFail($id);
        $kartu_pegawai->delete();

        return redirect()
            ->route('kartu-pegawai.index')
            ->with('success', 'Kartu Pegawai berhasil dihapus');
    }


}
