<?php

namespace App\Controllers;

use App\Models\PengirimanModel;
use App\Models\JobOrderModel;

class Pengiriman extends BaseController
{
    public function index()
    {
        $model = new PengirimanModel();
        
        $search = $this->request->getGet('search');
        $status_filter = $this->request->getGet('status');
        $perPage = $this->request->getGet('per_page') ?? 10;

        if ($search) {
            $model->groupStart()
                ->like('nomor_pengiriman', $search)
                ->orLike('nama_driver', $search)
                ->orLike('alamat_tujuan', $search)
                ->groupEnd();
        }

        if ($status_filter) {
            $model->where('status', $status_filter);
        }

        $jobOrderModel = new JobOrderModel();

        $data = [
            'judul' => 'Manajemen Pengiriman',
            'daftar_pengiriman' => $model->orderBy('tgl_pengiriman', 'DESC')->paginate($perPage),
            'pager' => $model->pager,
            'search' => $search,
            'status_filter' => $status_filter,
            'per_page' => $perPage,
            'list_joborder' => $jobOrderModel->where('status', 'Selesai')->findAll(),
            'pengiriman_menunggu' => (new PengirimanModel())->where('status', 'Menunggu')->countAllResults(),
            'pengiriman_proses' => (new PengirimanModel())->where('status', 'Dalam Pengiriman')->countAllResults(),
            'pengiriman_terima' => (new PengirimanModel())->where('status', 'Terima Penuh')->countAllResults(),
        ];

        return view('pengiriman', $data);
    }

    public function simpan()
    {
        $model = new PengirimanModel();

        $rules = [
            'nomor_pengiriman' => 'required|is_unique[pengiriman.nomor_pengiriman]',
            'job_order_id' => 'required|numeric',
            'nama_driver' => 'required|min_length[3]',
            'no_telp_driver' => 'required|min_length[10]',
            'alamat_tujuan' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid!');
        }

        try {
            $model->insert([
                'nomor_pengiriman' => strtoupper($this->request->getPost('nomor_pengiriman')),
                'job_order_id' => $this->request->getPost('job_order_id'),
                'tgl_pengiriman' => date('Y-m-d'),
                'nama_driver' => $this->request->getPost('nama_driver'),
                'no_telp_driver' => $this->request->getPost('no_telp_driver'),
                'no_plat_kendaraan' => $this->request->getPost('no_plat_kendaraan'),
                'alamat_tujuan' => $this->request->getPost('alamat_tujuan'),
                'nama_penerima' => $this->request->getPost('nama_penerima'),
                'no_telp_penerima' => $this->request->getPost('no_telp_penerima'),
                'status' => 'Menunggu',
                'keterangan' => $this->request->getPost('keterangan')
            ]);

            return redirect()->to('/pengiriman')->with('success', 'Data pengiriman berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $model = new PengirimanModel();
        $pengiriman = $model->find($id);

        if (!$pengiriman) {
            return redirect()->to('/pengiriman')->with('error', 'Data tidak ditemukan!');
        }

        return $this->response->setJSON($pengiriman);
    }

    public function update()
    {
        $model = new PengirimanModel();
        $id = $this->request->getPost('id');

        // Check if record exists
        $pengiriman = $model->find($id);
        if (!$pengiriman) {
            return redirect()->to('/pengiriman')->with('error', 'Data pengiriman tidak ditemukan!');
        }

        // Get input nomor_pengiriman and normalize for comparison
        $inputNomor = strtoupper($this->request->getPost('nomor_pengiriman'));
        $currentNomor = strtoupper($pengiriman['nomor_pengiriman']);

        // Check if nomor_pengiriman is unique (only if it changed)
        if ($inputNomor !== $currentNomor) {
            $existingNomor = $model->where('nomor_pengiriman', $inputNomor)
                                   ->where('id !=', $id)
                                   ->first();
            
            if ($existingNomor) {
                return redirect()->back()->withInput()->with('error', 'Nomor pengiriman sudah terdaftar!');
            }
        }

        $rules = [
            'nomor_pengiriman' => 'required|min_length[3]',
            'nama_driver' => 'required|min_length[3]',
            'no_telp_driver' => 'required|min_length[10]',
            'alamat_tujuan' => 'required|min_length[10]',
            'status' => 'required|in_list[Menunggu,Dalam Pengiriman,Terima Penuh,Kembali]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorMessages = array_values($errors);
            $errorMsg = implode('<br>', $errorMessages);
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        try {
            $updateData = [
                'nomor_pengiriman' => $inputNomor,
                'nama_driver' => $this->request->getPost('nama_driver'),
                'no_telp_driver' => $this->request->getPost('no_telp_driver'),
                'no_plat_kendaraan' => $this->request->getPost('no_plat_kendaraan'),
                'alamat_tujuan' => $this->request->getPost('alamat_tujuan'),
                'nama_penerima' => $this->request->getPost('nama_penerima'),
                'no_telp_penerima' => $this->request->getPost('no_telp_penerima'),
                'status' => $this->request->getPost('status'),
                'keterangan' => $this->request->getPost('keterangan')
            ];

            if ($this->request->getPost('status') === 'Terima Penuh') {
                $updateData['tgl_diterima'] = date('Y-m-d');
            }

            $result = $model->update($id, $updateData);

            if ($result) {
                return redirect()->to('/pengiriman')->with('success', 'Data pengiriman berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $model = new PengirimanModel();

        try {
            $pengiriman = $model->find($id);
            if (!$pengiriman) {
                return redirect()->to('/pengiriman')->with('error', 'Data tidak ditemukan!');
            }

            $model->delete($id);
            return redirect()->to('/pengiriman')->with('success', 'Data pengiriman berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/pengiriman')->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
