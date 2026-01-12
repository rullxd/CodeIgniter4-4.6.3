<?php

namespace App\Controllers;

use App\Models\MesinPercetakanModel;

class MesinPercetakan extends BaseController
{
    public function index()
    {
        $model = new MesinPercetakanModel();
        
        $search = $this->request->getGet('search');
        $kondisi_filter = $this->request->getGet('kondisi');
        $perPage = $this->request->getGet('per_page') ?? 10;

        if ($search) {
            $model->groupStart()
                ->like('kode_mesin', $search)
                ->orLike('nama_mesin', $search)
                ->orLike('tipe', $search)
                ->groupEnd();
        }

        if ($kondisi_filter) {
            $model->where('kondisi', $kondisi_filter);
        }

        $data = [
            'judul' => 'Manajemen Mesin Percetakan',
            'daftar_mesin' => $model->orderBy('created_at', 'DESC')->paginate($perPage),
            'pager' => $model->pager,
            'search' => $search,
            'kondisi_filter' => $kondisi_filter,
            'per_page' => $perPage,
            'total_mesin' => $model->countAllResults(),
            'mesin_baik' => (new MesinPercetakanModel())->where('kondisi', 'Baik')->countAllResults(),
        ];

        return view('mesin_percetakan', $data);
    }

    public function simpan()
    {
        $model = new MesinPercetakanModel();

        $rules = [
            'kode_mesin' => 'required|min_length[3]|max_length[30]|is_unique[mesin_percetakan.kode_mesin]',
            'nama_mesin' => 'required|min_length[5]|max_length[100]',
            'tipe' => 'required|min_length[3]|max_length[50]',
            'tahun_pembelian' => 'numeric|exact_length[4]',
            'kondisi' => 'required|in_list[Baik,Cukup,Rusak,Non-Aktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid!');
        }

        try {
            $model->insert([
                'kode_mesin' => strtoupper($this->request->getPost('kode_mesin')),
                'nama_mesin' => $this->request->getPost('nama_mesin'),
                'tipe' => $this->request->getPost('tipe'),
                'tahun_pembelian' => $this->request->getPost('tahun_pembelian'),
                'kapasitas' => $this->request->getPost('kapasitas'),
                'kondisi' => $this->request->getPost('kondisi'),
                'lokasi' => $this->request->getPost('lokasi'),
                'keterangan' => $this->request->getPost('keterangan')
            ]);

            return redirect()->to('/mesin')->with('success', 'Mesin berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $model = new MesinPercetakanModel();
        $mesin = $model->find($id);

        if (!$mesin) {
            return redirect()->to('/mesin')->with('error', 'Data tidak ditemukan!');
        }

        return $this->response->setJSON($mesin);
    }

    public function update()
    {
        $model = new MesinPercetakanModel();
        $id = $this->request->getPost('id');

        // Check if record exists
        $mesin = $model->find($id);
        if (!$mesin) {
            return redirect()->to('/mesin')->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'kode_mesin' => "required|is_unique[mesin_percetakan.kode_mesin,id,{$id}]",
            'nama_mesin' => 'required|min_length[5]',
            'tipe' => 'required|min_length[3]',
            'kondisi' => 'required|in_list[Baik,Cukup,Rusak,Non-Aktif]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorMsg = implode('<br>', array_values($errors));
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        try {
            $result = $model->update($id, [
                'kode_mesin' => strtoupper($this->request->getPost('kode_mesin')),
                'nama_mesin' => $this->request->getPost('nama_mesin'),
                'tipe' => $this->request->getPost('tipe'),
                'tahun_pembelian' => $this->request->getPost('tahun_pembelian'),
                'kapasitas' => $this->request->getPost('kapasitas'),
                'kondisi' => $this->request->getPost('kondisi'),
                'lokasi' => $this->request->getPost('lokasi'),
                'keterangan' => $this->request->getPost('keterangan')
            ]);

            if ($result) {
                return redirect()->to('/mesin')->with('success', 'Mesin berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $model = new MesinPercetakanModel();

        try {
            $mesin = $model->find($id);
            if (!$mesin) {
                return redirect()->to('/mesin')->with('error', 'Data tidak ditemukan!');
            }

            $model->delete($id);
            return redirect()->to('/mesin')->with('success', 'Mesin "' . $mesin['nama_mesin'] . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/mesin')->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
