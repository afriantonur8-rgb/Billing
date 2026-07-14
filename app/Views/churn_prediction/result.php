<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- FIX #4: Gunakan variabel $title dari Controller -->
    <title><?= $title ?? 'Hasil Prediksi Churn' ?> - Billing Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">📋 Hasil Prediksi Churn</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <h5>❌ Error</h5>
                                <p><?= esc($error) ?></p>
                                <a href="<?= site_url('churn-prediction') ?>" class="btn btn-outline-danger">Kembali</a>
                            </div>
                        <?php else: ?>

                            <?php
                            // FIX #1: Gunakan key 'prediction' sesuai output Flask API
                            // Asumsi Flask mengembalikan angka 1 (Churn) atau 0 (Loyal)
                            $predictionVal = null;
                            if (isset($result['prediction'])) {
                                $predictionVal = $result['prediction'];
                            } elseif (isset($customer['prediction_result'])) {
                                $predictionVal = $customer['prediction_result'];
                            }

                            $isChurn = ($predictionVal == 1);

                            $probabilityPercent = 0.0;
                            if (isset($result['probability_percent'])) {
                                $probabilityPercent = (float)$result['probability_percent'];
                            } elseif (isset($customer['prediction_probability'])) {
                                $rawProb = (float)$customer['prediction_probability'];
                                // Jika disimpan dalam desimal (misal 0.85), konversi ke persen (85%)
                                $probabilityPercent = ($rawProb <= 1.0) ? ($rawProb * 100) : $rawProb;
                            }
                            ?>

                            <div class="alert <?= $isChurn ? 'alert-danger' : 'alert-success' ?>">
                                <h4 class="text-center">
                                    <?php if ($isChurn): ?>
                                        ⚠️ PELANGGAN BERISIKO CHURN
                                    <?php else: ?>
                                        ✅ PELANGGAN LOYAL
                                    <?php endif; ?>
                                </h4>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>ID Pelanggan:</strong> <?= esc($customer_id) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Probabilitas Churn:</strong>
                                        <span class="badge <?= $isChurn ? 'bg-danger' : 'bg-success' ?>">
                                            <!-- Gunakan number_format agar rapi, misal 85.50% -->
                                            <?= isset($result['probability_percent']) ? number_format($result['probability_percent'], 2) . '%' : 'N/A' ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <strong>Rekomendasi:</strong><br>
                                        <?php if ($isChurn): ?>
                                            🔴 Segera lakukan tindakan retensi:
                                            <ul>
                                                <li>Hubungi pelanggan via email/telepon</li>
                                                <li>Berikan diskon atau promo khusus</li>
                                                <li>Tanyakan kendala yang dialami</li>
                                            </ul>
                                        <?php else: ?>
                                            🟢 Pelanggan dalam kondisi baik. Pertahankan dengan:
                                            <ul>
                                                <li>Program loyalitas</li>
                                                <li>Penawaran upsell yang relevan</li>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- FIX #3: Tampilkan detail data pelanggan dari variabel $customer -->
                            <div class="card mt-3">
                                <div class="card-header bg-light">
                                    <strong>👤 Data Pelanggan yang Diprediksi</strong>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-bordered">
                                        <tr>
                                            <th width="40%">Nama Perusahaan</th>
                                            <td><?= esc($customer['nama_pelanggan'] ?? '-') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Tipe Paket</th>
                                            <td><?= esc($customer['paket_layanan'] ?? '-') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Monthly Fee</th>
                                            <td>Rp <?= isset($customer['monthly_fee']) ? number_format($customer['monthly_fee'], 0, ',', '.') : '-' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Tenure (Bulan)</th>
                                            <td><?= esc($customer['tenure_months'] ?? '-') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Rata-rata Penggunaan/Jam</th>
                                            <td><?= esc($customer['avg_weekly_usage_hours'] ?? '-') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Support Tickets</th>
                                            <td><?= esc($customer['support_tickets'] ?? '-') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Gagal Bayar</th>
                                            <td><?= esc($customer['payment_failures'] ?? '-') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Terakhir Login (Hari lalu)</th>
                                            <td><?= esc($customer['last_login_days_ago'] ?? '-') ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header bg-secondary text-white">
                                    <strong>📊 Detail Prediksi</strong>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Status Prediksi</th>
                                            <!-- FIX #2: Ganti $result['status'] dengan teks berdasarkan logika -->
                                            <td>
                                                <span class="badge <?= $isChurn ? 'bg-danger' : 'bg-success' ?>">
                                                    <?= $isChurn ? 'CHURN' : 'LOYAL' ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Skor Probabilitas</td>
                                            <td><?= isset($result['probability_percent']) ? number_format($result['probability_percent'], 2) . '%' : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <td>Model yang Digunakan</td>
                                            <td>LightGBM (model terbaik dari komparasi)</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="mt-3 text-center">
                                <a href="<?= site_url('churn-prediction') ?>" class="btn btn-primary">Prediksi Lagi</a>
                                <a href="<?= site_url('churn-prediction/predict-all') ?>" class="btn btn-warning">Lihat Semua Risiko</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>