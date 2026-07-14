<?php

/** @var array{churn:int, loyal:int, total:int} $distribution */
/** @var array $importance */
/** @var string $title */

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Prediksi Churn' ?> - Billing Admin</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5 mb-5">

        <div class="row justify-content-center">

            <div class="col-lg-10">

                <!-- Card Prediksi -->
                <div class="card shadow-sm">

                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            🔮 Prediksi Churn Pelanggan
                        </h4>
                    </div>

                    <div class="card-body">

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= session()->getFlashdata('error') ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= site_url('churn-prediction/predict-single') ?>" method="POST">

                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="user_id" class="form-label">
                                    ID Pelanggan
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="user_id"
                                    name="user_id"
                                    placeholder="Masukkan ID Pelanggan"
                                    required>

                                <div class="form-text">
                                    Contoh : 1, 2, 3, dst.
                                </div>

                            </div>

                            <a href="<?= site_url('admin/index') ?>" class="btn btn-outline-primary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Prediksi Sekarang
                            </button>

                            <a href="<?= site_url('churn-prediction/predict-all') ?>" class="btn btn-warning">
                                Lihat Semua Risiko
                            </a>

                        </form>

                    </div>

                </div>

                <!-- Card Informasi -->
                <div class="card shadow-sm mt-4">

                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            📊 Informasi Model Prediksi
                        </h5>
                    </div>

                    <div class="card-body">

                        <!-- Navigation Tab -->
                        <ul class="nav nav-tabs" id="informationTab" role="tablist">

                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link active"
                                    id="model-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#model"
                                    type="button"
                                    role="tab">

                                    Model

                                </button>

                            </li>

                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link"
                                    id="feature-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#feature"
                                    type="button"
                                    role="tab">

                                    Feature Importance

                                </button>

                            </li>

                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link"
                                    id="distribution-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#distribution"
                                    type="button"
                                    role="tab">

                                    Distribusi churn

                                </button>

                            </li>

                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link"
                                    id="lightgbm-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#lightgbm"
                                    type="button"
                                    role="tab">

                                    LightGBM

                                </button>

                            </li>

                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content border border-top-0 p-4" id="informationTabContent">

                            <!-- TAB MODEL -->
                            <div
                                class="tab-pane fade show active"
                                id="model"
                                role="tabpanel"
                                aria-labelledby="model-tab">

                                <div class="row mb-4">

                                    <div class="col-md-4 mb-3">
                                        <div class="card border-primary shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <h1>🤖</h1>
                                                <h6 class="fw-bold">Algoritma</h6>
                                                <span class="badge bg-primary fs-6">LightGBM</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="card border-success shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <h1>📂</h1>
                                                <h6 class="fw-bold">Dataset</h6>
                                                <span class="badge bg-success fs-6">
                                                    Customer Churn
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <div class="card border-warning shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <h1>👥</h1>
                                                <h6 class="fw-bold">Jumlah Data</h6>
                                                <span class="badge bg-warning text-dark fs-6">
                                                    2.800 Pelanggan
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center border-primary shadow-sm">
                                            <div class="card-body">
                                                <h6 class="text-muted">Accuracy</h6>
                                                <h3 class="text-primary fw-bold">62.74%</h3>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center border-success shadow-sm">
                                            <div class="card-body">
                                                <h6 class="text-muted">Precision</h6>
                                                <h3 class="text-success fw-bold">67.21%</h3>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center border-warning shadow-sm">
                                            <div class="card-body">
                                                <h6 class="text-muted">Recall</h6>
                                                <h3 class="text-warning fw-bold">68.19%</h3>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <div class="card text-center border-danger shadow-sm">
                                            <div class="card-body">
                                                <h6 class="text-muted">F1-Score</h6>
                                                <h3 class="text-danger fw-bold">67.70%</h3>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="alert alert-info mt-3 mb-0">
                                    <h6 class="fw-bold">📌 Ringkasan Model</h6>

                                    <p class="mb-1">
                                        Model prediksi churn menggunakan algoritma <strong>LightGBM</strong>
                                        yang telah dilatih menggunakan <strong>2.800 data pelanggan</strong>.
                                    </p>

                                    <p class="mb-0">
                                        Evaluasi model dilakukan menggunakan metrik
                                        <strong>Accuracy</strong>,
                                        <strong>Precision</strong>,
                                        <strong>Recall</strong>, dan
                                        <strong>F1-Score</strong> untuk mengukur kemampuan model dalam
                                        mengklasifikasikan pelanggan yang berpotensi churn.
                                    </p>
                                </div>


                            </div>

                            <!-- TAB FEATURE IMPORTANCE -->
                            <div
                                class="tab-pane fade"
                                id="feature"
                                role="tabpanel"
                                aria-labelledby="feature-tab">

                                <h5 class="mb-3">
                                    📈 Faktor yang Mempengaruhi Prediksi Churn
                                </h5>

                                <p class="text-muted">
                                    Grafik berikut menunjukkan tingkat kepentingan setiap fitur
                                    pada model LightGBM.
                                </p>
                                <canvas id="featureImportanceChart"></canvas>

                            </div>

                            <!-- TAB DATASET -->
                            <div
                                class="tab-pane fade"
                                id="distribution"
                                role="tabpanel"
                                aria-labelledby="distribution-tab">

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="card border-success shadow-sm">
                                            <div class="card-body text-center">

                                                <h1>🟢</h1>

                                                <h5>Loyal</h5>

                                                <h2 class="text-success">

                                                    <?= $distribution['loyal']; ?>

                                                </h2>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="card border-danger shadow-sm">
                                            <div class="card-body text-center">

                                                <h1>🔴</h1>

                                                <h5>Churn</h5>

                                                <h2 class="text-danger">

                                                    <?= $distribution['churn']; ?>

                                                </h2>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="card border-primary shadow-sm">

                                            <div class="card-body text-center">

                                                <h1>👥</h1>

                                                <h5>Total</h5>

                                                <h2 class="text-primary">

                                                    <?= $distribution['total']; ?>

                                                </h2>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <hr>

                                <div class="d-flex justify-content-center">
                                    <div style="width:350px; height:350px;">
                                        <canvas id="distributionChart"></canvas>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <?php if (!empty($importance)): ?>

        <script>
            const labels = [
                <?php foreach ($importance as $item): ?> '<?= esc($item['feature']) ?>',
                <?php endforeach; ?>
            ];

            const values = [
                <?php foreach ($importance as $item): ?>
                    <?= $item['importance'] ?>,
                <?php endforeach; ?>
            ];

            const ctx = document.getElementById('featureImportanceChart');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Feature Importance',
                        data: values,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            const distributionChart = document.getElementById('distributionChart');

            if (distributionChart) {

                new Chart(distributionChart, {

                    type: 'pie',

                    data: {

                        labels: ['Loyal', 'Churn'],

                        datasets: [{

                            data: [
                                <?= $distribution['loyal']; ?>,
                                <?= $distribution['churn']; ?>
                            ]

                        }]

                    },

                    options: {
                        responsive: true
                    }
                });

            }
        </script>

    <?php endif; ?>

</body>

</html>