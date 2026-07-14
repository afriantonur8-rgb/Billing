<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerChurnModel extends Model
{
    protected $table            = 'churn_customers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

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
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'id_karyawan'       => 'required|integer',
        'nama_pelanggan'    => 'required|string|max_length[255]',
        'paket_layanan'     => 'required|string|max_length[100]',
        'prediction_result' => 'required|in_list[0,1]'
    ];

    protected $validationMessages = [
        'prediction_result' => [
            'in_list' => 'Hasil prediksi harus berupa klasifikasi biner (0 untuk Loyal, 1 untuk Churn).'
        ]
    ];

    public function getDistribution()
    {
        $churn = $this->where('prediction_result', 1)->countAllResults();

        $loyal = $this->where('prediction_result', 0)->countAllResults();

        return [
            'churn' => $churn,
            'loyal' => $loyal,
            'total' => $churn + $loyal
        ];
    }
}
