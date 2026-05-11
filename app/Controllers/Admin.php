<?php

namespace App\Controllers;

use App\Models\InvoiceModel;

class Admin extends BaseController
{
    public function index()
    {
        
        $db      = \Config\Database::connect();
        $builder = $db->table('invoice');

        // 1. MENGHITUNG TOTAL PENDAPATAN (Hanya dari Invoice yang Lunas)
       $totalPendapatan = $db->table('pembayaran')
                              ->selectSum('nominal_bayar') 
                              ->get()
                              ->getRow()->nominal_bayar ?? 0;

        $jumlahLunas = $db->table('pembayaran')->countAllResults();

        $jumlahPending = $db->table('invoice')
                           ->where('status_invoice', 'unpaid')
                           ->countAllResults();
                        
        $klienaktif = $db->table('karyawan')
                        ->countAllResults();

        $query = $builder->select('tipe_paket, COUNT(*) as jumlah')
                         ->groupBy('tipe_paket')
                         ->get();

        $data_paket = $query->getResultArray();

        // Pisahkan label dan nilainya untuk Chart.js
        $labels = [];
        $counts = [];
        foreach ($data_paket as $row) {
            $labels[] = $row['tipe_paket'];
            $counts[] = (int)$row['jumlah'];
        }

        $data = [
            'total_pendapatan' => $totalPendapatan,
            'jumlah_lunas'     => $jumlahLunas,
            'jumlah_pending'   => $jumlahPending,
            'klien_aktif'      => $klienaktif,
            'package_labels'   => json_encode($labels ?: []),
            'package_counts'   => json_encode($counts ?: []),
        ];


        return view('admin/laporan', $data);
    }  
}
