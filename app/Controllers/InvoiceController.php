<?php

namespace App\Controllers;

use App\Models\InvoiceModel;
use App\Models\KaryawanModel;
use CodeIgniter\Controller;

class InvoiceController extends BaseController
{
    public function index()
    {
        $invoiceModel = new InvoiceModel();

        // 1. Ambil parameter dari Query String (URL)
        $status = $this->request->getGet('status');
        $paket  = $this->request->getGet('paket');
        $search = $this->request->getGet('search');
        $page   = $this->request->getGet('page') ?? 1;

        // 2. Ambil statistik menggunakan method dari Model (yang sudah disesuaikan)
        $stats = $invoiceModel->getInvoiceStats();

        // 3. Jika ada parameter pencarian
        if (!empty($search)) {
            $invoices = $invoiceModel->searchInvoices($search, 10, $page);
        } else {
            // Ambil data invoice ter-JOIN dengan Karyawan & Pembayaran
            $invoices = $invoiceModel->getInvoicesWithKaryawan($status, $paket, 10, $page);
        }

        // 4. Kirim data ke View
        $data = [
            'invoices'           => $invoices,
            'pager'              => $invoiceModel->pager,
            'currentPage'        => $page,
            'stats'              => $stats,
            'searchTerm'         => $search,
            'currentPaketFilter' => $paket,
            'currentStatus'      => $status,
        ];

        return view('admin/index', $data);
    }

    public function review($id_invoice = null)
    {
        $invoiceModel = new InvoiceModel();
        $karyawanModel = new KaryawanModel();

        $invoice = $invoiceModel->find($id_invoice);
        $karyawan = $karyawanModel->find($invoice['id_karyawan']);
        $detail = $invoiceModel->getFullDetails($id_invoice);

        $data = [
            'detail' => $detail,
            'title' => 'Detail Pelanggan'
        ];

        return view('review', $data);
    }

    public function store()
    {
        helper(['form', 'text']);
        // 🔹 Validasi input form
        $rules = [
            'id_karyawan'        => 'required',
            'tipe_paket'         => 'required',
            'deskripsi_paket'    => 'required',
            'periode_langganan'  => 'required|integer',
            'harga_per_bulan'    => 'required|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 🔹 Generate nomor invoice unik
        $nomorInvoice = 'INV-' . date('Ymd') . '-' . strtoupper(random_string('alnum', 6));

        // 🔹 Hitung data keuangan
        $periode = (int) $this->request->getPost('periode_langganan');
        $hargaPerBulan = (float) $this->request->getPost('harga_per_bulan');
        $subtotal = $periode * $hargaPerBulan;
        $discountPercentage = (float) ($this->request->getPost('discount_percentage') ?? 0);
        $discountAmount = $subtotal * $discountPercentage / 100;
        $subtotalSetelahDiskon = $subtotal - $discountAmount;
        $pajakPercentage = (float) ($this->request->getPost('pajak_percentage') ?? 11);
        $pajakAmount = $subtotalSetelahDiskon * $pajakPercentage / 100;
        $totalHarga = $subtotalSetelahDiskon + $pajakAmount;

        // 🔹 Hitung tanggal
        $tanggalInvoice = date('Y-m-d');
        $tanggalMulai = $this->request->getPost('tanggal_mulai') ?? $tanggalInvoice;
        $tanggalBerakhir = date('Y-m-d', strtotime("+$periode month", strtotime($tanggalMulai)));
        $tanggalJatuhTempo = date('Y-m-d', strtotime("+7 days", strtotime($tanggalInvoice)));

        // 🔹 Simpan ke database
        $dataToSave = [
            'nomor_invoice'           => $nomorInvoice,
            'id_karyawan'             => $this->request->getPost('id_karyawan'),
            'tipe_paket'              => $this->request->getPost('tipe_paket'),
            'deskripsi_paket'         => $this->request->getPost('deskripsi_paket'),
            'periode_langganan'       => $periode,
            'tanggal_mulai'           => $tanggalMulai,
            'tanggal_berakhir'        => $tanggalBerakhir,
            'harga_per_bulan'         => $hargaPerBulan,
            'subtotal'                => $subtotal,
            'discount_percentage'     => $discountPercentage,
            'discount_amount'         => $discountAmount,
            'subtotal_setelah_diskon' => $subtotalSetelahDiskon,
            'pajak_percentage'        => $pajakPercentage,
            'pajak_amount'            => $pajakAmount,
            'total_harga'             => $totalHarga,
            'tanggal_invoice'         => $tanggalInvoice,
            'tanggal_jatuh_tempo'     => $tanggalJatuhTempo,
            'status_invoice'          => 'unpaid',
        ];

        $invoiceModel = new InvoiceModel();
        $invoiceModel->save($dataToSave);

        $newInvoiceId = $invoiceModel->getInsertID();

        session()->setFlashdata('message', 'Invoice ' . $nomorInvoice . ' berhasil dibuat.');

        $tipePaket = strtolower($this->request->getPost('tipe_paket'));
        $paketSlug = 'dasar';

        if (strpos($tipePaket, 'pro') !== false) {
            $paketSlug = 'pro';
        } elseif (strpos($tipePaket, 'elite') !== false) {
            $paketSlug = 'elite';
        }

        session()->setFlashdata('message', 'Invoice ' . $nomorInvoice . ' berhasil dibuat dan sedang ditinjau.');

        return redirect()->to(base_url('invoice/' . $paketSlug . '/' . $newInvoiceId));
    }

    public function show($paketSlug = null, $id = null)
    {
        $model = new InvoiceModel();
        $invoice = $model->find($id);

        $namaPaketDiDB = strtolower($invoice['tipe_paket']);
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
