<?php

namespace App\Controllers;

use App\Models\StaffGudangModel;
use App\Models\MesinPercetakanModel;
use App\Models\BahanBakuModel;
use App\Models\JobOrderModel;
use App\Models\PengirimanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $staffModel = new StaffGudangModel();
        $mesinModel = new MesinPercetakanModel();
        $bahanModel = new BahanBakuModel();
        $jobModel = new JobOrderModel();
        $pengirimanModel = new PengirimanModel();

        // Statistics
        $data = [
            'judul' => 'Dashboard',
            'total_staff' => $staffModel->countAllResults(),
            'staff_aktif' => $staffModel->where('status', 'Aktif')->countAllResults(),
            'total_mesin' => $mesinModel->countAllResults(),
            'mesin_baik' => $mesinModel->where('kondisi', 'Baik')->countAllResults(),
            'total_bahan' => $bahanModel->countAllResults(),
            'stok_rendah' => $bahanModel->where('stok_sekarang <=', 'stok_minimum', false)->countAllResults(),
            'job_menunggu' => $jobModel->where('status', 'Menunggu')->countAllResults(),
            'job_proses' => $jobModel->where('status', 'Sedang Proses')->countAllResults(),
            'job_selesai' => $jobModel->where('status', 'Selesai')->countAllResults(),
            'pengiriman_menunggu' => $pengirimanModel->where('status', 'Menunggu')->countAllResults(),
            'pengiriman_proses' => $pengirimanModel->where('status', 'Dalam Pengiriman')->countAllResults(),
            'pengiriman_selesai' => $pengirimanModel->where('status', 'Terima Penuh')->countAllResults(),
            
            // Recent data
            'recent_jobs' => $jobModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
            'recent_shipments' => $pengirimanModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
        ];

        return view('dashboard', $data);
    }
}
