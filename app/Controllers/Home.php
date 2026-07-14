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

    public function tambah_customer()
    {
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_perusahaan' => 'required|min_length[3]|max_length[100]',
            'nama_pic' => 'required|min_length[3]|max_length[100]',
            'jabatan_pic' => 'required|min_length[2]|max_length[100]',
            'email_perusahaan' => 'required|valid_email|max_length[100]',
            'telepon_perusahaan' => 'permit_empty|max_length[20]',
            'alamat_perusahaan' => 'permit_empty|max_length[255]',
        ]);

        if (!$validation->run($this->request->getPost())) {
            // Jika validasi gagal, kembalikan dengan error
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon lengkapi data dengan benar: ' . implode(', ', $validation->getErrors()));
        }

        // Siapkan data untuk disimpan
        $data = [
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'nama_pic' => $this->request->getPost('nama_pic'),
            'jabatan_pic' => $this->request->getPost('jabatan_pic'),
            'email_perusahaan' => $this->request->getPost('email_perusahaan'),
            'telepon_perusahaan' => $this->request->getPost('telepon_perusahaan'),
            'alamat_perusahaan' => $this->request->getPost('alamat_perusahaan'),
        ];

        // Simpan ke database
        $KaryawanModel = new KaryawanModel();

        try {
            $insertId = $KaryawanModel->insert($data);

            if ($insertId) {
                return redirect()->back()
                    ->with('success', 'Customer baru berhasil ditambahkan! ID: #' . $insertId);
            } else {
                return redirect()->back()
                    ->with('error', 'Gagal menambahkan customer. Silakan coba lagi.');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    
}
