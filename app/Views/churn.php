<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Prediksi Churn' ?> - Billing Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">🔮 Prediksi Churn Pelanggan</h4>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>

                        <form action="<?= site_url('churn-prediction/predict-single') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="user_id" class="form-label">ID Pelanggan</label>
                                <input type="number" class="form-control" id="user_id" name="user_id"
                                    placeholder="Masukkan ID pelanggan" required>
                                <div class="form-text">Contoh: 1, 2, 3, ...</div>
                            </div>
                            <button type="submit" class="btn btn-primary">Prediksi Sekarang</button>
                            <a href="<?= site_url('churn-prediction/predict-all') ?>" class="btn btn-warning">Lihat Semua Risiko</a>
                        </form>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">📊 Informasi</h5>
                    </div>
                    <div class="card-body">
                        <p>Modul prediksi ini menggunakan algoritma <strong>LightGBM</strong>
                            yang telah dilatih dengan data historis 2.800 pelanggan.</p>
                        <p>Akurasi model: <strong>85%</strong> (F1-Score: 0.83)</p>
                        <p>Fitur yang digunakan: monthly_fee, usage_hours, support_tickets,
                            payment_failures, tenure_months, last_login, plan_type</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>