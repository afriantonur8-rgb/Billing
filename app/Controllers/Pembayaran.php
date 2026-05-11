<?php

namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\InvoiceModel;

class Pembayaran extends BaseController
{
    protected $pembayaranModel;
    protected $invoiceModel;

    public function __construct()
    {
        $this->pembayaranModel = new PembayaranModel();
        $this->invoiceModel = new InvoiceModel();
    }

    public function create()
    {
        // Ambil data invoice untuk dropdown
        $invoice = $this->invoiceModel->getInvoicesWithKaryawan();

        $data = [
            'title' => 'Tambah Data Pembayaran - SNOBA HRIS',
            'invoices' => $invoice,
            'validation' => \Config\Services::validation()
        ];

        return view('pembayaran', $data);
    }

    /**
     * Menyimpan data pembayaran baru
     */
    public function store()
    {
        try {
            // Validasi input
            $rules = [
                'id_invoice' => 'required|integer',
                'nomor_invoice' => 'required|max_length[50]',
                'metode_pembayaran' => 'required|in_list[transfer,virtual_account,credit_card]',
                'bank_tujuan' => 'permit_empty|max_length[50]',
                'nominal_bayar' => 'required',
                'tanggal_bayar' => 'required|valid_date',
                'tanggal_konfirmasi' => 'permit_empty|valid_date',
                'status_pembayaran' => 'required|in_list[pending,paid,confirmed,rejected]',
                'catatan_admin' => 'permit_empty|max_length[1000]',
                'bukti_bayar' => [
                    'rules' => 'uploaded[bukti_bayar]|max_size[bukti_bayar,2048]|mime_in[bukti_bayar,image/jpeg,image/png,application/pdf]',
                    'errors' => [
                        'uploaded' => 'Bukti bayar harus diupload',
                        'max_size' => 'Ukuran file maksimal 2MB',
                        'mime_in' => 'Format file harus JPG, PNG, atau PDF'
                    ]
                ]
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
            }

            // Handle file upload
            $file = $this->request->getFile('bukti_bayar');
            $fileName = null;

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/bukti_bayar', $fileName);
            }

            // Prepare data
            $data = [
                'id_invoice' => $this->request->getPost('id_invoice'),
                'nomor_invoice' => $this->request->getPost('nomor_invoice'),
                'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
                'bank_tujuan' => $this->request->getPost('bank_tujuan'),
                'nominal_bayar' => str_replace('.', '', $this->request->getPost('nominal_bayar')),
                'tanggal_bayar' => $this->request->getPost('tanggal_bayar'),
                'tanggal_konfirmasi' => $this->request->getPost('tanggal_konfirmasi') ?: null,
                'bukti_bayar' => $fileName,
                'status_pembayaran' => $this->request->getPost('status_pembayaran'),
                'catatan_admin' => $this->request->getPost('catatan_admin')
            ];

            // Simpan data
            if ($this->pembayaranModel->save($data)) {
                // Update status invoice jika pembayaran confirmed
                if ($data['status_pembayaran'] === 'confirmed') {
                    $this->invoiceModel->update($data['id_invoice'], ['status_invoice' => 'paid']);
                }

                return redirect()->to('admin/index')->with('success', 'Data pembayaran berhasil disimpan!');
            } else {
                throw new \Exception('Gagal menyimpan data pembayaran');
            }

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function validateNominal()
    {
        $id_invoice = $this->request->getPost('id_invoice');
        $nominal = $this->request->getPost('nominal');

        if (!$id_invoice || !$nominal) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ]);
        }

        // Ambil total invoice
        $invoice = $this->invoiceModel->find($id_invoice);
        if (!$invoice) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invoice tidak ditemukan'
            ]);
        }

        $totalInvoice = $invoice['total_harga'];
        $nominal = str_replace('.', '', $nominal);

        if ($nominal > $totalInvoice) {
            return $this->response->setJSON([
                'status' => 'warning',
                'message' => 'Nominal pembayaran melebihi total invoice. Kelebihan akan dianggap sebagai deposit.'
            ]);
        } elseif ($nominal < $totalInvoice) {
            return $this->response->setJSON([
                'status' => 'warning',
                'message' => 'Nominal pembayaran kurang dari total invoice. Status akan tetap pending.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Nominal pembayaran sesuai'
            ]);
        }
    }

    public function checkExistingPayment()
    {
        $id_invoice = $this->request->getPost('id_invoice');

        if (!$id_invoice) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID Invoice tidak valid'
            ]);
        }

        $existingPayment = $this->pembayaranModel->where('id_invoice', $id_invoice)->first();

        if ($existingPayment) {
            return $this->response->setJSON([
                'status' => 'exists',
                'data' => $existingPayment,
                'message' => 'Sudah ada data pembayaran untuk invoice ini'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'ok',
                'message' => 'Belum ada data pembayaran'
            ]);
        }
    }
}