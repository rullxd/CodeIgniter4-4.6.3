<?php

namespace App\Controllers;

use App\Models\StaffGudangModel;

class StaffGudangController extends BaseController
{
    public function index()
    {
        $model = new StaffGudangModel();
        
        $search = $this->request->getGet('search');
        $jabatan_filter = $this->request->getGet('jabatan');
        $shift_filter = $this->request->getGet('shift');
        $status_filter = $this->request->getGet('status');
        $perPage = $this->request->getGet('per_page') ?? 10;

        // Apply filters
        if ($search) {
            $model->groupStart()
                ->like('nip', $search)
                ->orLike('nama_lengkap', $search)
                ->orLike('jabatan', $search)
                ->orLike('no_telepon', $search)
                ->orLike('alamat', $search)
                ->groupEnd();
        }

        if ($jabatan_filter) {
            $model->where('jabatan', $jabatan_filter);
        }

        if ($shift_filter) {
            $model->where('shift', $shift_filter);
        }

        if ($status_filter) {
            $model->where('status', $status_filter);
        }

        // FIX #3: Get statistics yang konsisten dengan filter
        $total_staff = $model->countAllResults(false);
        
        // Reset untuk hitung stats keseluruhan (tidak mengikuti filter)
        $staff_aktif = (new StaffGudangModel())->where('status', 'Aktif')->countAllResults();
        $staff_cuti = (new StaffGudangModel())->where('status', 'Cuti')->countAllResults();

        $data = [
            'judul' => 'Manajemen Staf Gudang Percetakan',
            'daftar_staff' => $model->orderBy('created_at', 'DESC')->paginate($perPage),
            'pager' => $model->pager,
            'search' => $search,
            'jabatan_filter' => $jabatan_filter,
            'shift_filter' => $shift_filter,
            'status_filter' => $status_filter,
            'per_page' => $perPage,
            'list_jabatan' => (new StaffGudangModel())->distinct()->select('jabatan')->orderBy('jabatan', 'ASC')->findAll(),
            'total_staff' => $total_staff,
            'staff_aktif' => $staff_aktif,
            'staff_cuti' => $staff_cuti
        ];

        return view('staff_gudang', $data);
    }

    public function simpan()
    {
        $model = new StaffGudangModel();

        $rules = [
            'nip' => 'required|min_length[3]|max_length[20]|is_unique[staff_gudang.nip]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'jabatan' => 'required|min_length[3]|max_length[50]',
            'no_telepon' => 'required|min_length[10]|max_length[20]',
            'alamat' => 'required|min_length[5]',
            'shift' => 'required|in_list[Pagi,Siang,Malam]',
            'status' => 'required|in_list[Aktif,Non-Aktif,Cuti]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid! Periksa kembali input Anda.');
        }

        try {
            $model->insert([
                'nip' => strtoupper($this->request->getPost('nip')),
                'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'jabatan' => $this->request->getPost('jabatan'),
                'no_telepon' => $this->request->getPost('no_telepon'),
                'alamat' => $this->request->getPost('alamat'),
                'shift' => $this->request->getPost('shift'),
                'status' => $this->request->getPost('status')
            ]);

            return redirect()->to('/staff')->with('success', 'Data staf berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $model = new StaffGudangModel();
        $staff = $model->find($id);

        if (!$staff) {
            return redirect()->to('/staff')->with('error', 'Data staf tidak ditemukan!');
        }

        return $this->response->setJSON($staff);
    }

    public function update()
    {
        $model = new StaffGudangModel();
        $id = $this->request->getPost('id');

        // Check if record exists
        $staff = $model->find($id);
        if (!$staff) {
            return redirect()->to('/staff')->with('error', 'Data staf tidak ditemukan!');
        }

        // Get input NIP and normalize for comparison
        $inputNip = strtoupper($this->request->getPost('nip'));
        $currentNip = strtoupper($staff['nip']);

        // Check if NIP is unique (only if it changed)
        if ($inputNip !== $currentNip) {
            $existingNip = $model->where('nip', $inputNip)
                                 ->where('id !=', $id)
                                 ->first();
            
            if ($existingNip) {
                return redirect()->back()->withInput()->with('error', 'NIP sudah terdaftar untuk staf lain!');
            }
        }

        // FIX #4: Validasi dengan syntax yang benar
        $rules = [
            'nip' => 'required|min_length[3]|max_length[20]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'jabatan' => 'required|min_length[3]|max_length[50]',
            'no_telepon' => 'required|min_length[10]|max_length[20]',
            'alamat' => 'required|min_length[5]',
            'shift' => 'required|in_list[Pagi,Siang,Malam]',
            'status' => 'required|in_list[Aktif,Non-Aktif,Cuti]'
        ];

        if (!$this->validate($rules)) {
            // FIX #1: Format error message dengan benar (bukan JSON)
            $errors = $this->validator->getErrors();
            $errorMessages = array_values($errors);
            $errorMsg = implode('<br>', $errorMessages);
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        try {
            $updateData = [
                'nip' => $inputNip,
                'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'jabatan' => $this->request->getPost('jabatan'),
                'no_telepon' => $this->request->getPost('no_telepon'),
                'alamat' => $this->request->getPost('alamat'),
                'shift' => $this->request->getPost('shift'),
                'status' => $this->request->getPost('status')
            ];
            
            $result = $model->update($id, $updateData);
            
            if ($result) {
                return redirect()->to('/staff')->with('success', 'Data staf berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $model = new StaffGudangModel();

        try {
            $staff = $model->find($id);
            
            if (!$staff) {
                return redirect()->to('/staff')->with('error', 'Data staf tidak ditemukan!');
            }

            $model->delete($id);
            return redirect()->to('/staff')->with('success', 'Data staf "' . $staff['nama_lengkap'] . '" berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/staff')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
