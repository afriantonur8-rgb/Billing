<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table            = 'invoice';
    protected $primaryKey       = 'id_invoice';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nomor_invoice',
        'id_karyawan',
        'tipe_paket',
        'deskripsi_paket',
        'periode_langganan',
        'tanggal_mulai',
        'tanggal_berakhir',
        'harga_per_bulan',
        'subtotal',
        'discount_percentage',
        'discount_amount',
        'subtotal_setelah_diskon',
        'pajak_percentage',
        'pajak_amount',
        'total_harga',
        'tanggal_invoice',
        'tanggal_jatuh_tempo',
        'status_invoice',
        'created_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Get invoices with karyawan data with pagination support
     */
    public function getInvoicesWithKaryawan($status = null, $paket = null, $perPage = 10, $page = 1)
    {
        $this->builder()->resetQuery();

        $this->select('invoice.*, karyawan.nama_perusahaan, pembayaran.status_pembayaran, pembayaran.id_pembayaran')
            ->join('karyawan', 'karyawan.id_karyawan = invoice.id_karyawan', 'left')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice', 'left');

        if ($status && $status !== 'all') {
            if ($status === 'pending') {
                // Pending diambil jika status_invoice di tabel invoice = unpaid
                $this->where('invoice.status_invoice', 'unpaid');
            } elseif (in_array($status, ['confirmed', 'paid'])) {
                $this->groupStart()
                    ->where('pembayaran.status_pembayaran', 'confirmed')
                    ->orWhere('pembayaran.status_pembayaran', 'paid')
                    ->groupEnd();
            } elseif ($status === 'rejected') {
                $this->where('pembayaran.status_pembayaran', 'rejected');
            }
        }

        if ($paket && $paket !== 'all') {
            $this->where('invoice.tipe_paket', $paket);
        }

        $this->orderBy('invoice.created_at', 'DESC');

        $db = \Config\Database::connect();
        $totalData = $db->table('invoice')->countAllResults();

        $offset = ($page - 1) * $perPage;
        $this->limit($perPage, $offset);
        $result = $this->get()->getResultArray();

        $result = $this->get()->getResultArray();

        $this->pager = \Config\Services::pager();
        $this->pager->setPath('admin/invoice');
        $this->pager->makeLinks($page, $perPage, $totalData, 'default_full');

        return $result;
    }

    /**
     * Get full details of an invoice
     */
    public function getFullDetails($id_invoice)
    {
        $this->builder()->resetQuery();

        return $this->select('invoice.*, karyawan.*, pembayaran.*, pembayaran.id_pembayaran as pid_pembayaran')
            ->join('karyawan', 'karyawan.id_karyawan = invoice.id_karyawan', 'left')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice', 'left')
            ->where('invoice.id_invoice', $id_invoice)
            ->first();
    }

    /**
     * Get invoice statistics - FIXED
     */
    public function getInvoiceStats()
    {
        $db = \Config\Database::connect();

        // 1. HITUNG PENDING (status_invoice = 'unpaid' di tabel invoice)
        $pendingCount = $db->table('invoice')
            ->where('status_invoice', 'unpaid')
            ->countAllResults();

        // 2. HITUNG PAID (status_pembayaran = 'paid' di tabel pembayaran)
        $paidCount = $db->table('pembayaran')
            ->where('status_pembayaran', 'paid')
            ->countAllResults();

        // 3. HITUNG CONFIRMED / LUNAS (status_pembayaran = 'confirmed' di tabel pembayaran)
        $confirmedCount = $db->table('pembayaran')
            ->where('status_pembayaran', 'confirmed')
            ->countAllResults();

        // 4. HITUNG REJECTED / GAGAL (status_pembayaran = 'rejected' di tabel pembayaran)
        $rejectedCount = $db->table('pembayaran')
            ->where('status_pembayaran', 'rejected')
            ->countAllResults();

        // 5. HITUNG TOTAL SEMUA INVOICE (Murni jumlah baris fisik di tabel invoice)
        $totalInvoices = $db->table('invoice')
            ->countAllResults();

        // 6. HITUNG TOTAL REVENUE
        $totalRevenue = $db->table('invoice')
            ->selectSum('total_harga')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice')
            ->where('pembayaran.status_pembayaran', 'paid')
            ->get()
            ->getRow()
            ->total_harga ?? 0;

        return [
            'pending'       => (int) $pendingCount,
            'paid'          => (int) $paidCount,
            'confirmed'     => (int) $confirmedCount,
            'rejected'      => (int) $rejectedCount,
            'total'         => (int) $totalInvoices, // Murni jumlah total fisik invoice
            'total_revenue' => (float) $totalRevenue
        ];
    }

    /**
     * Get invoices by status with pagination
     */
    public function getInvoicesByStatus($status, $perPage = 10, $page = 1)
    {
        $this->builder()->resetQuery();

        $this->select('invoice.*, karyawan.nama_perusahaan, pembayaran.status_pembayaran')
            ->join('karyawan', 'karyawan.id_karyawan = invoice.id_karyawan', 'left')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice', 'left');

        if ($status === 'pending') {
            $this->where('invoice.status_invoice', 'unpaid');
        } else {
            $this->where('pembayaran.status_pembayaran', $status);
        }

        $this->orderBy('invoice.created_at', 'DESC');

        $totalData = $this->countAllResults(false);
        $offset = ($page - 1) * $perPage;
        $this->limit($perPage, $offset);

        $result = $this->get()->getResultArray();

        $this->pager = \Config\Services::pager();
        $this->pager->setPath('admin/invoice');
        $this->pager->makeLinks($page, $perPage, $totalData, 'default_full');

        return $result;
    }

    /**
     * Search invoices with pagination
     */
    public function searchInvoices($keyword, $perPage = 10, $page = 1)
    {
        $this->builder()->resetQuery();

        $this->select('invoice.*, karyawan.nama_perusahaan, pembayaran.status_pembayaran')
            ->join('karyawan', 'karyawan.id_karyawan = invoice.id_karyawan', 'left')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice', 'left')
            ->groupStart()
            ->like('invoice.nomor_invoice', $keyword)
            ->orLike('invoice.tipe_paket', $keyword)
            ->orLike('karyawan.nama_perusahaan', $keyword)
            ->groupEnd();

        $this->orderBy('invoice.created_at', 'DESC');

        $totalData = $this->countAllResults(false);
        $offset = ($page - 1) * $perPage;
        $this->limit($perPage, $offset);

        $result = $this->get()->getResultArray();

        $this->pager = \Config\Services::pager();
        $this->pager->setPath('admin/invoice');
        $this->pager->makeLinks($page, $perPage, $totalData, 'default_full');

        return $result;
    }
}
