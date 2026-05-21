<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerChurnModel extends Model
{
    protected $table            = 'churn_customers'; // Sesuai nama tabel di database Anda
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    
    protected $allowedFields    = [
        'id_karyawan',
        'nama_pelanggan',
        'paket_layanan',
        'monthly_fee',
        'tenure_months',
        'support_tickets',
        'payment_failures',
        'avg_weekly_usage_hours',
        'last_login_days_ago',
        'prediction_result',
        'prediction_probability'
    ];

    
    protected $useTimestamps    = true; 
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; // Kosongkan karena ini tabel riwayat

    // Pastikan $casts ditulis dengan format array [key => value] yang benar
    // protected $casts = [
    //     'monthly_fee'            => 'float',
    //     'avg_weekly_usage_hours' => 'float',
    //     'prediction_probability' => 'float',
    //     'tenure_months'          => 'integer',
    //     'support_tickets'        => 'integer',
    //     'payment_failures'       => 'integer',
    //     'last_login_days_ago'    => 'integer',
    // ];

    protected $validationRules = [
        'id_karyawan'       => 'required|integer',
        'nama_pelanggan'    => 'required|string|max_length[255]',
        'paket_layanan'     => 'required|in_list[pro,elite]',
        'prediction_result' => 'required',
    ];

    protected $validationMessages = [
        'paket_layanan' => [
            'in_list' => 'Paket layanan harus berisi pro, elite.'
        ]
    ];
}