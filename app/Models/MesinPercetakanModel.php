<?php

namespace App\Models;

use CodeIgniter\Model;

class MesinPercetakanModel extends Model
{
    protected $table      = 'mesin_percetakan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'kode_mesin',
        'nama_mesin',
        'tipe',
        'tahun_pembelian',
        'kapasitas',
        'kondisi',
        'lokasi',
        'keterangan',
        'created_at',
        'updated_at'
    ];
}
