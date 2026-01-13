<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffGudangModel extends Model
{
    protected $table      = 'staff_gudang';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $skipValidation = true; // Rely on controller-level validation

    protected $allowedFields = [
        'nip',
        'nama_lengkap',
        'jabatan',
        'no_telepon',
        'alamat',
        'shift',
        'status',
        'created_at',
        'updated_at'
    ];

    // Model-level validation is intentionally disabled to avoid conflicts
}
