<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    public function user()
    {
        $model = new UserModel();
        
        $search = $this->request->getGet('search');
        $kota_filter = $this->request->getGet('kota');
        $perPage = $this->request->getGet('per_page') ?? 10;

        $builder = $model->builder();

        if ($search) {
            $builder->groupStart()
                ->like('Induk', $search)
                ->orLike('Nama_lengkap', $search)
                ->orLike('Alamat', $search)
                ->orLike('Kota', $search)
                ->groupEnd();
        }

        if ($kota_filter) {
            $builder->where('Kota', $kota_filter);
        }

        $data = [
            'judul' => 'Manajemen Data User',
            'daftar_user' => $model->orderBy('Induk', 'ASC')->paginate($perPage),
            'pager' => $model->pager,
            'search' => $search,
            'kota_filter' => $kota_filter,
            'per_page' => $perPage,
            'list_kota' => $model->distinct()->select('Kota')->orderBy('Kota', 'ASC')->findAll()
        ];

        return view('user', $data);
    }

    public function simpan_user()
    {
        $model = new UserModel();

        $rules = [
            'induk' => 'required|min_length[3]|max_length[20]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'alamat' => 'required|min_length[5]',
            'kota' => 'required|min_length[3]|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid! Periksa kembali input Anda.');
        }

        try {
            $model->insert([
                'Induk' => $this->request->getPost('induk'),
                'Nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'Alamat' => $this->request->getPost('alamat'),
                'Kota' => $this->request->getPost('kota'),
            ]);

            return redirect()->to('/user')->with('success', 'Data user berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($induk)
    {
        $model = new UserModel();
        $user = $model->find($induk);

        if (!$user) {
            return redirect()->to('/user')->with('error', 'Data user tidak ditemukan!');
        }

        return $this->response->setJSON($user);
    }

    public function update()
    {
        $model = new UserModel();
        $induk_lama = $this->request->getPost('induk_lama');
        $induk_baru = $this->request->getPost('induk');

        // Check if record exists
        $user = $model->find($induk_lama);
        if (!$user) {
            return redirect()->to('/user')->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'induk' => 'required|min_length[3]|max_length[20]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'alamat' => 'required|min_length[5]',
            'kota' => 'required|min_length[3]|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid! Periksa kembali input Anda.');
        }

        try {
            if ($induk_lama != $induk_baru) {
                // Check if new induk already exists
                $exists = $model->find($induk_baru);
                if ($exists) {
                    return redirect()->back()->withInput()->with('error', 'Nomor Induk baru sudah terdaftar!');
                }
                
                $model->delete($induk_lama);
                $result = $model->insert([
                    'Induk' => $induk_baru,
                    'Nama_lengkap' => $this->request->getPost('nama_lengkap'),
                    'Alamat' => $this->request->getPost('alamat'),
                    'Kota' => $this->request->getPost('kota'),
                ]);
            } else {
                $result = $model->update($induk_lama, [
                    'Nama_lengkap' => $this->request->getPost('nama_lengkap'),
                    'Alamat' => $this->request->getPost('alamat'),
                    'Kota' => $this->request->getPost('kota'),
                ]);
            }

            if ($result) {
                return redirect()->to('/user')->with('success', 'Data user berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data: ' . $e->getMessage());
        }
    }

    public function delete($induk)
    {
        $model = new UserModel();

        try {
            $user = $model->find($induk);
            
            if (!$user) {
                return redirect()->to('/user')->with('error', 'Data user tidak ditemukan!');
            }

            $model->delete($induk);
            return redirect()->to('/user')->with('success', 'Data user berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/user')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
