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
        $page   = (int) ($this->request->getGet('page') ?? 1);

        // 2. Ambil statistik menggunakan method dari Model
        $stats = $invoiceModel->getInvoiceStats();

        // 3. Eksekusi pencarian atau filter utama
        if (!empty($search)) {
            $invoices = $invoiceModel->searchInvoices($search, 10, $page);
        } else {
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
        if (!$id_invoice) {
            return redirect()->to(base_url('admin/invoice'))->with('error', 'ID Invoice tidak ditemukan.');
        }

        $invoiceModel = new InvoiceModel();
        
        // Cukup gunakan getFullDetails yang sudah meng-JOIN data Karyawan & Pembayaran secara utuh
        $detail = $invoiceModel->getFullDetails($id_invoice);

        if (!$detail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data invoice tidak ditemukan.');
        }

        $data = [
            'detail' => $detail,
            'title'  => 'Detail Pelanggan - ' . ($detail['nama_perusahaan'] ?? 'Tanpa Perusahaan')
        ];

        return view('review', $data);
    }

    public function store()
    {
        helper(['form', 'text']);
        
        $rules = [
            'id_karyawan'       => 'required',
            'tipe_paket'        => 'required',
            'deskripsi_paket'   => 'required',
            'periode_langganan' => 'required|integer',
            'harga_per_bulan'   => 'required|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nomorInvoice = 'INV-' . date('Ymd') . '-' . strtoupper(random_string('alnum', 6));

        $periode               = (int) $this->request->getPost('periode_langganan');
        $hargaPerBulan         = (float) $this->request->getPost('harga_per_bulan');
        $subtotal              = $periode * $hargaPerBulan;
        $discountPercentage    = (float) ($this->request->getPost('discount_percentage') ?? 0);
        $discountAmount        = ($subtotal * $discountPercentage) / 100;
        $subtotalSetelahDiskon = $subtotal - $discountAmount;
        $pajakPercentage       = (float) ($this->request->getPost('pajak_percentage') ?? 11);
        $pajakAmount           = ($subtotalSetelahDiskon * $pajakPercentage) / 100;
        $totalHarga            = $subtotalSetelahDiskon + $pajakAmount;

        $tanggalInvoice   = date('Y-m-d');
        $tanggalMulai     = $this->request->getPost('tanggal_mulai') ?? $tanggalInvoice;
        $tanggalBerakhir  = date('Y-m-d', strtotime("+$periode month", strtotime($tanggalMulai)));
        $tanggalJatuhTempo = date('Y-m-d', strtotime("+7 days", strtotime($tanggalInvoice)));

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

        if (!$invoice) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Invoice tidak ditemukan.');
        }

        $namaPaketDiDB = strtolower($invoice['tipe_paket']);

        // Default template view ke paket dasar jika tidak pro/elite
        $templateView = 'invoice/dasar';

        if (strpos($namaPaketDiDB, 'pro') !== false) {
            $templateView = 'invoice/pro';
        } elseif (strpos($namaPaketDiDB, 'elite') !== false) {
            $templateView = 'invoice/elite';
        }

        $data = [
            'title'   => 'Detail Invoice ' . $invoice['nomor_invoice'],
            'invoice' => $invoice
        ];

        return view($templateView, $data);
    }
}