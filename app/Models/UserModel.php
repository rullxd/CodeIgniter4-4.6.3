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

    protected $allowedFields = [
        'nip',
        'nama_lengkap',
        'jabatan',
        'no_telepon',
        'alamat',
        'shift',
        'status'
    ];

    protected $validationRules = [
        'nip' => 'required|min_length[3]|max_length[20]|is_unique[staff_gudang.nip,id,{id}]',
        'nama_lengkap' => 'required|min_length[3]|max_length[100]',
        'jabatan' => 'required|min_length[3]|max_length[50]',
        'no_telepon' => 'required|min_length[10]|max_length[20]',
        'alamat' => 'required|min_length[5]',
        'shift' => 'required|in_list[Pagi,Siang,Malam]',
        'status' => 'required|in_list[Aktif,Non-Aktif,Cuti]'
    ];

    protected $validationMessages = [
        'nip' => [
            'required' => 'NIP harus diisi',
            'is_unique' => 'NIP sudah terdaftar'
        ]
    ];
}
