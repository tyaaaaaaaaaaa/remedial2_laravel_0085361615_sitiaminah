<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Paket extends Model
{
    use HasFactory;

    protected $table='tb_paket';
    protected $primaryKey = 'id_paket';
    public $timestamps = false;
    protected $fillable = [
        'id_paket',
        'kode_resi',
        'nama_pengirim',
        'tujuan_kota',
        'berat_kg',
        'tanggal_kirim',
        'status',
    ];
}
