<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'user';
    protected $primaryKey = 'Induk';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'Induk',
        'Nama_lengkap',
        'Alamat',
        'Kota'
    ];

    protected $validationRules = [
        'Induk' => 'required|min_length[3]|max_length[20]',
        'Nama_lengkap' => 'required|min_length[3]|max_length[100]',
        'Alamat' => 'required|min_length[5]',
        'Kota' => 'required|min_length[3]|max_length[50]'
    ];

    protected $validationMessages = [
        'Induk' => [
            'required' => 'Nomor Induk harus diisi',
        ],
        'Nama_lengkap' => [
            'required' => 'Nama Lengkap harus diisi'
        ]
    ];
}
