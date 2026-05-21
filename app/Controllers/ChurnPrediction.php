<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CustomerChurnModel;
use GuzzleHttp\Client;

class ChurnPrediction extends BaseController
{
    private $flaskApiUrl;

    public function __construct()
    {
        $this->flaskApiUrl = 'http://127.0.0.1:5000';
    }

    public function index()
    {
        $data['title'] = 'Prediksi Churn Pelanggan';
        return view('churn', $data);
    }

    private function preprocessCustomerData($customer)
    {
        $paket = strtolower($customer['tipe_paket'] ?? '');

        // SIMPAN NAMA PAKET ASLI UNTUK DATABASE
        $customer['raw_paket'] = $customer['tipe_paket'];

        // MAPPING UNTUK FLASK API
        if (strpos($paket, 'pro') !== false) {
            $customer['plan_type'] = 'Standard';
        } elseif (strpos($paket, 'elite') !== false) {
            $customer['plan_type'] = 'Premium';
        } else {
            $customer['plan_type'] = 'Basic';
        }

        $statusInvoice = strtolower($customer['status_invoice'] ?? '');
        $customer['payment_failures'] = ($statusInvoice === 'unpaid') ? 1 : 0;

        unset($customer['tipe_paket']);
        unset($customer['status_invoice']);

        return $customer;
    }

    /**
     * FIX #1 & #3: Cek prediksi existing menggunakan raw SQL
     * Menghindari masalah escape DATE() dan akumulasi WHERE di loop
     */
    private function checkExistingPrediction($idKaryawan)
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        return $db->query(
            "SELECT * FROM churn_customers WHERE id_karyawan = ? AND DATE(created_at) = ? LIMIT 1",
            [$idKaryawan, $today]
        )->getRowArray();
    }

    /**
     * FIX #2: Gunakan insert() dengan instance model baru setiap kali
     * Menghindari retain state pada save() di dalam loop
     */
    private function savePrediction($data)
    {
        $model = new CustomerChurnModel();
        $model->insert($data);
    }

    // Endpoint untuk prediksi satu pelanggan
    public function predictSingle($id = null)
    {
        if (!$id) {
            $id = $this->request->getPost('user_id');
        }

        if (!$id) {
            return redirect()->to('/churn-prediction')->with('error', 'ID Pelanggan harus diisi');
        }

        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT
                k.id_karyawan,
                k.nama_perusahaan AS nama_pelanggan,
                i.harga_per_bulan AS monthly_fee,
                i.periode_langganan AS tenure_months,
                k.support_tickets AS support_tickets,
                k.avg_weekly_usage_hours,
                k.last_login_days_ago,
                i.status_invoice,
                i.tipe_paket
            FROM karyawan k
            JOIN invoice i ON i.id_karyawan = k.id_karyawan
            WHERE k.id_karyawan = ?
            ORDER BY i.id_invoice DESC
            LIMIT 1
        ", [$id]);

        $customer = $query->getRowArray();

        if (!$customer) {
            return redirect()->to('/churn-prediction')->with('error', 'Pelanggan tidak ditemukan');
        }

        $customerProcessed = $this->preprocessCustomerData($customer);

        try {
            $payload = [
                'monthly_fee'            => (float)$customerProcessed['monthly_fee'],
                'avg_weekly_usage_hours' => (float)$customerProcessed['avg_weekly_usage_hours'],
                'support_tickets'        => (int)$customerProcessed['support_tickets'],
                'payment_failures'       => (int)$customerProcessed['payment_failures'],
                'tenure_months'          => (int)$customerProcessed['tenure_months'],
                'last_login_days_ago'    => (int)$customerProcessed['last_login_days_ago'],
                'plan_type'              => $customerProcessed['plan_type']
            ];

            $client = new Client();
            $response = $client->post($this->flaskApiUrl . '/predict', [
                'json'    => $payload,
                'timeout' => 10
            ]);

            $result = json_decode($response->getBody(), true);

            // FIX #1: Gunakan helper method, bukan Model where() langsung
            $existing = $this->checkExistingPrediction($customer['id_karyawan']);

            if (!$existing) {
                // FIX #2: Gunakan helper method, bukan save() langsung
                $this->savePrediction([
                    'id_karyawan'            => $customer['id_karyawan'],
                    'nama_pelanggan'         => $customerProcessed['nama_pelanggan'],
                    'paket_layanan'          => $customerProcessed['raw_paket'], // Simpan paket asli untuk referensi
                    'monthly_fee'            => $customerProcessed['monthly_fee'],
                    'tenure_months'          => $customerProcessed['tenure_months'],
                    'support_tickets'        => $customerProcessed['support_tickets'],
                    'payment_failures'       => $customerProcessed['payment_failures'],
                    'avg_weekly_usage_hours' => $customerProcessed['avg_weekly_usage_hours'],
                    'last_login_days_ago'    => $customerProcessed['last_login_days_ago'],
                    'prediction_result'      => $result['prediction'],
                    'prediction_probability' => $result['probability_percent']
                ]);
            }

            return view('churn_prediction/result', [
                'title'       => 'Hasil Prediksi',
                'customer'    => $customerProcessed,
                'customer_id' => $id,
                'result'      => $result
            ]);
        } catch (\Exception $e) {
            return view('churn_prediction/result', [
                'title'       => 'Hasil Prediksi',
                'customer'    => $customerProcessed,
                'customer_id' => $id,
                'error'       => 'Gagal terhubung ke server prediksi: ' . $e->getMessage()
            ]);
        }
    }

    public function predictAll()
    {
        // FIX #6: Tambah waktu eksekusi untuk batch processing
        set_time_limit(300);

        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT
                k.id_karyawan,
                k.nama_perusahaan AS nama_pelanggan,
                i.harga_per_bulan AS monthly_fee,
                i.periode_langganan AS tenure_months,
                k.support_tickets AS support_tickets,
                k.avg_weekly_usage_hours,
                k.last_login_days_ago,
                i.status_invoice,
                i.tipe_paket
            FROM karyawan k
            JOIN invoice i 
            ON i.id_invoice = (
                SELECT MAX(id_invoice)
                FROM invoice
                WHERE id_karyawan = k.id_karyawan
            )
            LIMIT 100
        ");

        $customers = $query->getResultArray();

        $results = [];
        $errors  = [];

        $client = new Client();

        foreach ($customers as $customer) {

            // FIX #4: Jangan timpa variabel $customer, gunakan variabel terpisah
            $customerProcessed = $this->preprocessCustomerData($customer);

            $payload = [
                'monthly_fee'            => (float)$customerProcessed['monthly_fee'],
                'avg_weekly_usage_hours' => (float)$customerProcessed['avg_weekly_usage_hours'],
                'support_tickets'        => (int)$customerProcessed['support_tickets'],
                'payment_failures'       => (int)$customerProcessed['payment_failures'],
                'tenure_months'          => (int)$customerProcessed['tenure_months'],
                'last_login_days_ago'    => (int)$customerProcessed['last_login_days_ago'],
                'plan_type'              => $customerProcessed['plan_type']
            ];

            // FIX #5: Try-catch PER ITERASI, bukan keseluruhan loop
            try {
                $response = $client->post($this->flaskApiUrl . '/predict', [
                    'json'    => $payload,
                    'timeout' => 5
                ]);

                $result = json_decode($response->getBody(), true);

                // FIX #1 & #3: Gunakan helper method
                $existing = $this->checkExistingPrediction($customerProcessed['id_karyawan']);

                if (!$existing) {
                    // FIX #2: Gunakan helper method
                    $this->savePrediction([

                        'id_karyawan'            => $customerProcessed['id_karyawan'],
                        'nama_pelanggan'         => $customerProcessed['nama_pelanggan'],
                        'paket_layanan'          => $customerProcessed['raw_paket'],
                        'monthly_fee'            => $customerProcessed['monthly_fee'],
                        'tenure_months'          => $customerProcessed['tenure_months'],
                        'support_tickets'        => $customerProcessed['support_tickets'],
                        'payment_failures'       => $customerProcessed['payment_failures'],
                        'avg_weekly_usage_hours' => $customerProcessed['avg_weekly_usage_hours'],
                        'last_login_days_ago'    => $customerProcessed['last_login_days_ago'],
                        'prediction_result'      => $result['prediction'],
                        'prediction_probability' => $result['probability_percent']
                    ]);
                }

                $results[] = [
                    'id_karyawan' => $customerProcessed['id_karyawan'],
                    'name'        => $customerProcessed['nama_pelanggan'],
                    'prediction'  => $result['prediction'],
                    'probability' => $result['probability_percent']
                ];
            } catch (\Exception $e) {
                // Satu gagal, lanjut ke pelanggan berikutnya
                $errors[] = [
                    'id_karyawan' => $customerProcessed['id_karyawan'],
                    'name'        => $customerProcessed['nama_pelanggan'],
                    'error'       => $e->getMessage()
                ];
            }

            usleep(100000);
        }

        // Sorting berdasarkan probability tertinggi
        usort($results, function ($a, $b) {
            return $b['probability'] <=> $a['probability'];
        });

        return view('churn_prediction/list', [
            'title'   => 'Daftar Prediksi Churn',
            'results' => $results,
            'errors'  => $errors
        ]);
    }
}
