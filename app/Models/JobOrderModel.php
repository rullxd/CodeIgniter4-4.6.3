<?php

namespace App\Models;

use CodeIgniter\Model;

class JobOrderModel extends Model
{
    protected $table      = 'job_order';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'nomor_jo',
        'nama_pekerjaan',
        'deskripsi',
        'klien',
        'tipe_cetak',
        'ukuran',
        'jumlah_cetak',
        'status',
        'tgl_pemesanan',
        'tgl_deadline',
        'tgl_selesai',
        'mesin_id',
        'staff_id',
        'biaya_produksi',
        'keterangan',
        'created_at',
        'updated_at'
    ];
}
