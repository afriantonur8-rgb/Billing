<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use GuzzleHttp\Client;

class ChurnPrediction extends BaseController
{
    private $flaskApiUrl;
    
    public function __construct()
    {
        // URL Flask API (sesuaikan dengan IP laptop Anda)
        // Jika di localhost: http://127.0.0.1:5000
        // Jika di jaringan lain: http://[IP_LAPTOP]:5000
        $this->flaskApiUrl = 'http://127.0.0.1:5000';
    }
    
    // Halaman utama untuk prediksi
    public function index()
    {
        $data['title'] = 'Prediksi Churn Pelanggan';
        return view('churn', $data);
    }
    
    // Endpoint untuk prediksi satu pelanggan
    public function predictSingle($id = null)
    {
        if (!$id) {
            return redirect()->to('/churn-prediction');
        }
        
        // Ambil data pelanggan dari database
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT 
                monthly_fee,
                avg_weekly_usage_hours,
                support_tickets,
                payment_failures,
                tenure_months,
                last_login_days_ago,
                plan_type
            FROM customers 
            WHERE user_id = ?
        ", [$id]);
        
        $customer = $query->getRowArray();
        
        if (!$customer) {
            return redirect()->to('/churn-prediction')->with('error', 'Pelanggan tidak ditemukan');
        }
        
        // Panggil Flask API
        try {
            $client = new Client();
            $response = $client->post($this->flaskApiUrl . '/predict', [
                'json' => $customer,
                'timeout' => 10
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            return view('churn_prediction/result', [
                'title' => 'Hasil Prediksi',
                'customer' => $customer,
                'customer_id' => $id,
                'result' => $result
            ]);
            
        } catch (\Exception $e) {
            return view('churn_prediction/result', [
                'title' => 'Hasil Prediksi',
                'customer' => $customer,
                'customer_id' => $id,
                'error' => 'Gagal terhubung ke server prediksi: ' . $e->getMessage()
            ]);
        }
    }
    
    // Endpoint untuk prediksi massal (semua pelanggan berisiko)
    public function predictAll()
    {
        // Ambil semua pelanggan aktif
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT 
                user_id,
                monthly_fee,
                avg_weekly_usage_hours,
                support_tickets,
                payment_failures,
                tenure_months,
                last_login_days_ago,
                plan_type
            FROM customers
            WHERE status = 'active'
            LIMIT 100
        ");
        
        $customers = $query->getResultArray();
        $results = [];
        
        try {
            $client = new Client();
            
            foreach ($customers as $customer) {
                $response = $client->post($this->flaskApiUrl . '/predict', [
                    'json' => $customer,
                    'timeout' => 5
                ]);
                
                $result = json_decode($response->getBody(), true);
                $results[] = [
                    'user_id' => $customer['user_id'],
                    'name' => $customer['name'] ?? 'Pelanggan ' . $customer['user_id'],
                    'churn_risk' => $result['churn'],
                    'probability' => $result['probability_percent']
                ];
                
                // Delay kecil agar tidak overload API
                usleep(100000); // 0.1 detik
            }
            
            // Urutkan berdasarkan risiko churn tertinggi
            usort($results, function($a, $b) {
                return $b['churn_risk'] - $a['churn_risk'];
            });
            
            return view('churn_prediction/list', [
                'title' => 'Daftar Pelanggan Berisiko Churn',
                'results' => $results
            ]);
            
        } catch (\Exception $e) {
            return view('churn_prediction/list', [
                'title' => 'Daftar Pelanggan Berisiko Churn',
                'error' => 'Gagal memproses prediksi: ' . $e->getMessage(),
                'results' => []
            ]);
        }
    }
    
    // AJAX endpoint untuk prediksi real-time (opsional)
    public function ajaxPredict()
    {
        $input = $this->request->getJSON();
        
        if (!$input) {
            return $this->response->setJSON(['success' => false, 'error' => 'Data tidak valid']);
        }
        
        try {
            $client = new Client();
            $response = $client->post($this->flaskApiUrl . '/predict', [
                'json' => (array)$input,
                'timeout' => 10
            ]);
            
            return $this->response->setJSON(json_decode($response->getBody(), true));
            
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}