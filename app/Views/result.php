<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Prediksi Churn</title>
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
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger">
                                <h5>❌ Error</h5>
                                <p><?= $error ?></p>
                                <a href="/churn-prediction" class="btn btn-outline-danger">Kembali</a>
                            </div>
                        <?php else: ?>
                            <div class="alert <?= $result['churn'] == 1 ? 'alert-danger' : 'alert-success' ?>">
                                <h4 class="text-center">
                                    <?php if($result['churn'] == 1): ?>
                                        ⚠️ PELANGGAN BERISIKO CHURN
                                    <?php else: ?>
                                        ✅ PELANGGAN LOYAL
                                    <?php endif; ?>
                                </h4>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>ID Pelanggan:</strong> <?= $customer_id ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Probabilitas Churn:</strong> 
                                        <span class="badge <?= $result['churn'] == 1 ? 'bg-danger' : 'bg-success' ?>">
                                            <?= $result['probability_percent'] ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <strong>Rekomendasi:</strong><br>
                                        <?php if($result['churn'] == 1): ?>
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
                            
                            <div class="card mt-3">
                                <div class="card-header bg-secondary text-white">
                                    <strong>📊 Detail Prediksi</strong>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Metrik</th>
                                            <th>Nilai</th>
                                        </tr>
                                        <tr>
                                            <td>Status Prediksi</td>
                                            <td><?= $result['status'] ?></td>
                                        </tr>
                                        <tr>
                                            <td>Skor Probabilitas</td>
                                            <td><?= $result['probability_percent'] ?></td>
                                        </tr>
                                        <tr>
                                            <td>Model yang Digunakan</td>
                                            <td>LightGBM (model terbaik dari komparasi)</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="mt-3 text-center">
                                <a href="/churn-prediction" class="btn btn-primary">Prediksi Lagi</a>
                                <a href="/churn-prediction/predict-all" class="btn btn-warning">Lihat Semua Risiko</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>