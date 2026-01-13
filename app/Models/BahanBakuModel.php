<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanBakuModel extends Model
{
    protected $table      = 'bahan_baku';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'kode_bahan',
        'nama_bahan',
        'deskripsi',
        'satuan',
        'stok_awal',
        'stok_sekarang',
        'stok_minimum',
        'harga_satuan',
        'supplier',
        'status',
        'created_at',
        'updated_at'
    ];
}
