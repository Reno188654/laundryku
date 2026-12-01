<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';
    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'nama_layanan',
        'harga',
        'satuan',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_layanan', 'id_layanan');
    }
}
