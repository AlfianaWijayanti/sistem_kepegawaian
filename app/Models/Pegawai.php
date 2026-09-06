<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $fillable = ['nama','jabatan','divisi_id'];

    public function divisi(){
        return $this->belongsTo(Divisi::class);
    }
    public function KartuPegawai(){
        return $this->hasOne(KartuPegawai::class);
    }
    public function Pelatihans(){
        return $this->belongsToMany(Pelatihan::class,'mengikuti_pelatihans');
    }
}
