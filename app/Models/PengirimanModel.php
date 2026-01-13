<?php

namespace App\Models;

use CodeIgniter\Model;

class PengirimanModel extends Model
{
    protected $table      = 'pengiriman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'nomor_pengiriman',
        'job_order_id',
        'tgl_pengiriman',
        'alamat_tujuan',
        'kurir',
        'no_kendaraan',
        'driver_nama',
        'driver_telepon',
        'status',
        'tgl_terima',
        'penerima_nama',
        'catatan_pengiriman',
        'created_at',
        'updated_at'
    ];
}
