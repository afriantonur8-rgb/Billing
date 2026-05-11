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

    public function getInvoicesWithKaryawan($status = null, $paket = null)
    {
        $builder = $this->select('invoice.*, karyawan.nama_perusahaan, pembayaran.status_pembayaran')
            ->join('karyawan', 'karyawan.id_karyawan = invoice.id_karyawan', 'left')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice', 'left');

        if ($status) {
            if ($status === 'pending') {
                $builder->where('pembayaran.id_pembayaran IS NULL');
            } elseif (in_array($status, ['confirmed', 'paid', 'rejected'])) {
                $builder->groupStart()
                    ->where('pembayaran.status_pembayaran', 'confirmed')
                    ->orWhere('pembayaran.status_pembayaran', 'paid')
                    ->groupEnd();
            } elseif ($status === 'rejected') {
                $builder->where('pembayaran.status_pembayaran', 'rejected');
            }
        }

        if ($paket && $paket !== 'all') {
            $builder->where('invoice.tipe_paket', $paket);
        }
        
        return $builder->orderBy('invoice.created_at', 'DESC')->findAll();
    }
    public function getFullDetails($id_invoice)
    {
        return $this->select('invoice.*, karyawan.*, pembayaran.*, pembayaran.id_pembayaran as pid_pembayaran') // Ambil semua kolom, alias id_pembayaran
            ->join('karyawan', 'karyawan.id_karyawan = invoice.id_karyawan', 'left')
            ->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice', 'left')
            ->where('invoice.id_invoice', $id_invoice)
            ->first();
    }

    public function getInvoiceStats()
    {
        $paidCount = $this->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice')
            ->where('pembayaran.status_pembayaran', 'paid')->countAllResults();

        $confirmedCount = $this->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice')
            ->where('pembayaran.status_pembayaran', 'confirmed')->countAllResults();

        $rejectedCount = $this->join('pembayaran', 'pembayaran.id_invoice = invoice.id_invoice')
            ->where('pembayaran.status_pembayaran', 'rejected')->countAllResults();

        $totalInvoices = $this->countAllResults();

        $pendingCount = $totalInvoices - ($paidCount + $confirmedCount + $rejectedCount);

        $stats = [
            'pending'   => $pendingCount,
            'confirmed' => $paidCount + $confirmedCount,
            'rejected'  => $rejectedCount,
        ];

        return $stats;
    }
}
