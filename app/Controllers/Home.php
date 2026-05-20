<?php

namespace App\Controllers;

use App\Models\KaryawanModel;

class Home extends BaseController
{
    // Menampilkan daftar karyawan (Customer List)
    public function index()
    {
        $KaryawanModel = new KaryawanModel();

        $data = [
            'judul' => 'Customer List & Churn Analysis',
            // Ambil semua kolom yang diperlukan untuk tabel dan modal
            'list_karyawan' => $KaryawanModel->findAll() 
        ];

        return view('customer_list', $data); // Asumsi nama file view kamu customer_list.php
    }

    public function create()
    {

        $KaryawanModel = new \App\Models\KaryawanModel();

        $data = [
            'judul' => 'Form Invoice',
            'list_karyawan' => $KaryawanModel->select('id_karyawan, nama_pic, nama_perusahaan')
                ->orderBy('nama_pic', 'ASC')
                ->findAll()
        ];
    
        return view('create', $data);
    }

    public function update_features()
    {
        $KaryawanModel = new KaryawanModel();
        
        $id = $this->request->getPost('id_karyawan');
        $data = [
            'support_tickets'         => $this->request->getPost('support_tickets'),
            'avg_weekly_usage_hours' => $this->request->getPost('avg_weekly_usage_hours'),
            'last_login_days_ago'    => $this->request->getPost('last_login_days_ago'),
        ];

        if ($KaryawanModel->update($id, $data)) {
            return redirect()->back()->with('success', 'Data perilaku berhasil diperbarui!');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui data.');
        }
    }
}