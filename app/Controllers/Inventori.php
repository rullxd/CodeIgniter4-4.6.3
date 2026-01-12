<?php

namespace App\Controllers;

use App\Models\BahanBakuModel;

class Inventori extends BaseController
{
    public function index()
    {
        $model = new BahanBakuModel();
        
        $search = $this->request->getGet('search');
        $status_filter = $this->request->getGet('status');
        $perPage = $this->request->getGet('per_page') ?? 10;

        if ($search) {
            $model->groupStart()
                ->like('kode_bahan', $search)
                ->orLike('nama_bahan', $search)
                ->groupEnd();
        }

        if ($status_filter) {
            $model->where('status', $status_filter);
        }

        $data = [
            'judul' => 'Manajemen Inventori/Stok Bahan',
            'daftar_bahan' => $model->orderBy('stok_sekarang', 'ASC')->paginate($perPage),
            'list_bahan' => $model->orderBy('stok_sekarang', 'ASC')->findAll(),
            'pager' => $model->pager,
            'search' => $search,
            'status_filter' => $status_filter,
            'per_page' => $perPage,
            'total_bahan' => $model->countAllResults(),
            'stok_rendah' => (new BahanBakuModel())->where('stok_sekarang <=', 'stok_minimum', false)->countAllResults(),
        ];

        return view('inventori', $data);
    }

    public function simpan()
    {
        $model = new BahanBakuModel();

        $rules = [
            'kode_bahan' => 'required|is_unique[bahan_baku.kode_bahan]',
            'nama_bahan' => 'required|min_length[3]|max_length[100]',
            'satuan' => 'required|min_length[1]|max_length[20]',
            'stok_minimum' => 'required|numeric',
            'harga_satuan' => 'numeric',
            'status' => 'required|in_list[Tersedia,Habis,Dipesan]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid!');
        }

        try {
            $stok = $this->request->getPost('stok_awal') ?? 0;
            $model->insert([
                'kode_bahan' => strtoupper($this->request->getPost('kode_bahan')),
                'nama_bahan' => $this->request->getPost('nama_bahan'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'satuan' => $this->request->getPost('satuan'),
                'stok_awal' => $stok,
                'stok_sekarang' => $stok,
                'stok_minimum' => $this->request->getPost('stok_minimum'),
                'harga_satuan' => $this->request->getPost('harga_satuan'),
                'supplier' => $this->request->getPost('supplier'),
                'status' => $this->request->getPost('status')
            ]);

            return redirect()->to('/inventori')->with('success', 'Bahan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $model = new BahanBakuModel();
        $bahan = $model->find($id);

        if (!$bahan) {
            return redirect()->to('/inventori')->with('error', 'Data tidak ditemukan!');
        }

        return $this->response->setJSON($bahan);
    }

    public function update()
    {
        $model = new BahanBakuModel();
        $id = $this->request->getPost('id');

        // Check if record exists
        $bahan = $model->find($id);
        if (!$bahan) {
            return redirect()->to('/inventori')->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'kode_bahan' => "required|is_unique[bahan_baku.kode_bahan,id,{$id}]",
            'nama_bahan' => 'required|min_length[3]',
            'satuan' => 'required',
            'status' => 'required|in_list[Tersedia,Habis,Dipesan]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorMsg = implode('<br>', array_values($errors));
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        try {
            $result = $model->update($id, [
                'kode_bahan' => strtoupper($this->request->getPost('kode_bahan')),
                'nama_bahan' => $this->request->getPost('nama_bahan'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'satuan' => $this->request->getPost('satuan'),
                'stok_minimum' => $this->request->getPost('stok_minimum'),
                'harga_satuan' => $this->request->getPost('harga_satuan'),
                'supplier' => $this->request->getPost('supplier'),
                'status' => $this->request->getPost('status')
            ]);

            if ($result) {
                return redirect()->to('/inventori')->with('success', 'Bahan berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $model = new BahanBakuModel();

        try {
            $bahan = $model->find($id);
            if (!$bahan) {
                return redirect()->to('/inventori')->with('error', 'Data tidak ditemukan!');
            }

            $model->delete($id);
            return redirect()->to('/inventori')->with('success', 'Bahan "' . $bahan['nama_bahan'] . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/inventori')->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
