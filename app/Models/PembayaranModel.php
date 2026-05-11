<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id_pembayaran';
    protected $useAutoIncrement = true; 

    protected $allowedFields = [
        'id_invoice',
        'nomor_invoice',
        'metode_pembayaran',
        'bank_tujuan',
        'nominal_bayar',
        'tanggal_bayar',
        'tanggal_konfirmasi',
        'bukti_bayar',
        'status_pembayaran',
        'catatan_admin',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
