<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'username',
        'email',
        'password_hash',
        'nama_lengkap',
        'role',
        'status',
        'last_login',
        'created_at',
        'updated_at'
    ];

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'password_hash' => 'required|min_length[6]',
        'nama_lengkap' => 'permit_empty|max_length[100]',
        'role' => 'permit_empty|in_list[Admin,Manager,Staff,Viewer]',
        'status' => 'permit_empty|in_list[Aktif,Nonaktif]'
    ];

    protected $validationMessages = [
        'username' => [
            'required' => 'Username harus diisi',
            'is_unique' => 'Username sudah terdaftar'
        ],
        'email' => [
            'required' => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'is_unique' => 'Email sudah terdaftar'
        ]
    ];
}
