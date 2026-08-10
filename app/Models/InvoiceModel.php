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

        // Hitung total data sesuai filter yang aktif
        $totalData = $this->countAllResults(false);

        $offset = ($page - 1) * $perPage;
        $this->limit($perPage, $offset);

        // Disini dipanggil HANYA 1 kali saja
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
     * Get invoice statistics
     */
    public function getInvoiceStats()
    {
        $db = \Config\Database::connect();

        $pendingCount = $db->table('invoice')
            ->where('status_invoice', 'unpaid')
            ->countAllResults();

        $paidCount = $db->table('pembayaran')
            ->where('status_pembayaran', 'paid')
            ->countAllResults();

        $confirmedCount = $db->table('pembayaran')
            ->where('status_pembayaran', 'confirmed')
            ->countAllResults();

        $rejectedCount = $db->table('pembayaran')
            ->where('status_pembayaran', 'rejected')
            ->countAllResults();

        $totalInvoices = $db->table('invoice')
            ->countAllResults();

        $revenueRow = $db->table('invoice')
            ->selectSum('total_harga')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice')
            ->where('pembayaran.status_pembayaran', 'paid')
            ->get()
            ->getRow();

        $totalRevenue = $revenueRow ? ($revenueRow->total_harga ?? 0) : 0;

        return [
            'pending'       => (int) $pendingCount,
            'paid'          => (int) $paidCount,
            'confirmed'     => (int) $confirmedCount,
            'rejected'      => (int) $rejectedCount,
            'total'         => (int) $totalInvoices,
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
        $this->pager->setPath('admin/index');
        $this->pager->makeLinks($page, $perPage, $totalData, 'default_full');

        return $result;
    }
}