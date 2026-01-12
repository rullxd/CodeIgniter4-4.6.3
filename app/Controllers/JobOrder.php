<?php

namespace App\Controllers;

use App\Models\JobOrderModel;
use App\Models\MesinPercetakanModel;
use App\Models\StaffGudangModel;

class JobOrder extends BaseController
{
    public function index()
    {
        $model = new JobOrderModel();
        
        $search = $this->request->getGet('search');
        $status_filter = $this->request->getGet('status');
        $perPage = $this->request->getGet('per_page') ?? 10;

        if ($search) {
            $model->groupStart()
                ->like('nomor_jo', $search)
                ->orLike('nama_pekerjaan', $search)
                ->orLike('klien', $search)
                ->groupEnd();
        }

        if ($status_filter) {
            $model->where('status', $status_filter);
        }

        $mesinModel = new MesinPercetakanModel();
        $staffModel = new StaffGudangModel();

        $data = [
            'judul' => 'Manajemen Job Order',
            'daftar_jobs' => $model->orderBy('tgl_deadline', 'ASC')->paginate($perPage),
            'pager' => $model->pager,
            'search' => $search,
            'status_filter' => $status_filter,
            'per_page' => $perPage,
            'list_mesin' => $mesinModel->where('kondisi', 'Baik')->findAll(),
            'list_staff' => $staffModel->where('status', 'Aktif')->findAll(),
            'job_menunggu' => (new JobOrderModel())->where('status', 'Menunggu')->countAllResults(),
            'job_proses' => (new JobOrderModel())->where('status', 'Sedang Proses')->countAllResults(),
            'job_finishing' => (new JobOrderModel())->where('status', 'Finishing')->countAllResults(),
            'job_selesai' => (new JobOrderModel())->where('status', 'Selesai')->countAllResults(),
        ];

        return view('job_order', $data);
    }

    public function simpan()
    {
        $model = new JobOrderModel();

        $rules = [
            'nomor_jo' => 'required|is_unique[job_order.nomor_jo]',
            'nama_pekerjaan' => 'required|min_length[5]',
            'klien' => 'required|min_length[3]',
            'tipe_cetak' => 'required',
            'jumlah_cetak' => 'required|numeric',
            'tgl_deadline' => 'required|valid_date',
            'status' => 'required|in_list[Menunggu,Sedang Proses,Finishing,Selesai,Dibatalkan]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid!');
        }

        try {
            $model->insert([
                'nomor_jo' => strtoupper($this->request->getPost('nomor_jo')),
                'nama_pekerjaan' => $this->request->getPost('nama_pekerjaan'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'klien' => $this->request->getPost('klien'),
                'tipe_cetak' => $this->request->getPost('tipe_cetak'),
                'ukuran' => $this->request->getPost('ukuran'),
                'jumlah_cetak' => $this->request->getPost('jumlah_cetak'),
                'status' => $this->request->getPost('status'),
                'tgl_pemesanan' => date('Y-m-d'),
                'tgl_deadline' => $this->request->getPost('tgl_deadline'),
                'mesin_id' => $this->request->getPost('mesin_id'),
                'staff_id' => $this->request->getPost('staff_id'),
                'biaya_produksi' => $this->request->getPost('biaya_produksi'),
                'keterangan' => $this->request->getPost('keterangan')
            ]);

            return redirect()->to('/job-order')->with('success', 'Job order berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $model = new JobOrderModel();
        $job = $model->find($id);

        if (!$job) {
            return redirect()->to('/job-order')->with('error', 'Data tidak ditemukan!');
        }

        return $this->response->setJSON($job);
    }

    public function update()
    {
        $model = new JobOrderModel();
        $id = $this->request->getPost('id');

        // Check if record exists
        $jo = $model->find($id);
        if (!$jo) {
            return redirect()->to('/job-order')->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nomor_jo' => "required|is_unique[job_order.nomor_jo,id,{$id}]",
            'nama_pekerjaan' => 'required|min_length[5]',
            'status' => 'required|in_list[Menunggu,Sedang Proses,Finishing,Selesai,Dibatalkan]',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $errorMsg = implode('<br>', array_values($errors));
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        try {
            $result = $model->update($id, [
                'nomor_jo' => strtoupper($this->request->getPost('nomor_jo')),
                'nama_pekerjaan' => $this->request->getPost('nama_pekerjaan'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'klien' => $this->request->getPost('klien'),
                'status' => $this->request->getPost('status'),
                'tgl_deadline' => $this->request->getPost('tgl_deadline'),
                'mesin_id' => $this->request->getPost('mesin_id'),
                'staff_id' => $this->request->getPost('staff_id'),
                'biaya_produksi' => $this->request->getPost('biaya_produksi'),
                'tgl_selesai' => ($this->request->getPost('status') === 'Selesai') ? date('Y-m-d') : null
            ]);

            if ($result) {
                return redirect()->to('/job-order')->with('success', 'Job order berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $model = new JobOrderModel();

        try {
            $job = $model->find($id);
            if (!$job) {
                return redirect()->to('/job-order')->with('error', 'Data tidak ditemukan!');
            }

            $model->delete($id);
            return redirect()->to('/job-order')->with('success', 'Job order berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/job-order')->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
