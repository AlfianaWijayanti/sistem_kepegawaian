<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MengikutiPelatihan extends Model
{
    use HasFactory;

    protected $fillable = ['pegawai_id','pelatihan_id'];
public function pegawai(){
    return $this->belongsTo(pegawai::class);
}
public function pelatihan(){
    return $this->belongsTo(pelatihan::class);
}
}
