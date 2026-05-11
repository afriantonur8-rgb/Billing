<?php

namespace App\Controllers;

use App\Models\InvoiceModel;

class InvoiceController extends BaseController
{

    public function store()
    {
        // 1. Panggil helper yang dibutuhkan
        helper(['form', 'text']);

        // 2. Siapkan aturan validasi, termasuk untuk file upload
        $rules = [
            'paket_id'       => 'required',
            'nama_paket'     => 'required',
            'total_bayar'    => 'required|numeric',
            'payment_method' => 'required',
            'bukti_bayar'    => [
                'rules' => 'uploaded[bukti_bayar]|max_size[bukti_bayar,2048]|ext_in[bukti_bayar,jpg,jpeg,png,pdf]',
                'errors' => [
                    'uploaded' => 'Anda wajib mengupload bukti pembayaran.',
                    'max_size' => 'Ukuran file bukti bayar maksimal 2MB.',
                    'ext_in'   => 'Format file yang diterima hanya JPG, PNG, atau PDF.'
                ]
            ]
        ];

        // 3. Jalankan validasi
        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembalikan ke form dengan pesan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 4. Proses Upload File jika validasi berhasil
        $fileBuktiBayar = $this->request->getFile('bukti_bayar');
        $namaFileBuktiBayar = '';
        if ($fileBuktiBayar->isValid() && !$fileBuktiBayar->hasMoved()) {
            // Generate nama file random agar tidak ada duplikat
            $namaFileBuktiBayar = $fileBuktiBayar->getRandomName();
            // Pindahkan file ke folder public/uploads/bukti_bayar
            $fileBuktiBayar->move(ROOTPATH . 'public/uploads/bukti_bayar', $namaFileBuktiBayar);
        }

        // 5. Generate nomor invoice unik
        $nomorInvoice = 'INV-' . date('Ymd') . '-' . strtoupper(random_string('alnum', 6));

        // 6. Siapkan data yang akan disimpan ke database
        $dataToSave = [
            'nomor_invoice'     => $nomorInvoice,
            'paket_id'          => $this->request->getPost('paket_id'),
            'nama_paket'        => $this->request->getPost('nama_paket'),
            'total_bayar'       => $this->request->getPost('total_bayar'),
            'payment_method'    => $this->request->getPost('payment_method'),
            'bukti_bayar'       => $namaFileBuktiBayar, // Simpan nama file-nya
            'additional_notes'  => $this->request->getPost('additional_notes'),
            'status'            => 'pending' // Set status awal
        ];

        // 7. Gunakan Model untuk menyimpan data
        $invoiceModel = new InvoiceModel();
        $invoiceModel->save($dataToSave);

        $newInvoiceId = $invoiceModel->getInsertID();

        $namaPaket = strtolower($this->request->getPost('nama_paket'));
        $paketSlug = 'dasar';

        if (strpos($namaPaket, 'pro') !== false) {
            $paketSlug = 'pro';
        } elseif (strpos($namaPaket, 'elite') !== false) {
            $paketSlug = 'elite';
        }

        session()->setFlashdata('message', 'Invoice ' . $nomorInvoice . ' berhasil dibuat dan sedang ditinjau.');

        return redirect()->to(base_url('invoice/' . $paketSlug . '/' . $newInvoiceId));
    }

    public function show($paketSlug = null, $id = null)
    {
        $model = new InvoiceModel();
        $invoice = $model->find($id);

        $namaPaketDiDB = strtolower($invoice['nama_paket']);
        if (strpos($namaPaketDiDB, $paketSlug) === false) {
            return redirect()->to(base_url('invoice/' . (strpos($namaPaketDiDB, 'pro') ? 'pro' : 'elite') . '/' . $id));
        }


        $data = [
            'title'   => 'Detail Invoice ' . $invoice['nomor_invoice'],
            'invoice' => $invoice
        ];

        if (strpos($namaPaketDiDB, 'pro') !== false) {
            $templateView = 'invoice/pro';
        } elseif (strpos($namaPaketDiDB, 'elite') !== false) {
            $templateView = 'invoice/elite';
        }

        // Tampilkan view yang sudah dipilih
        return view($templateView, $data);
    }
}
