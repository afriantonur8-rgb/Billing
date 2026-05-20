<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- FIX #4: Gunakan variabel $title -->
    <title><?= $title ?? 'Daftar Risiko Churn' ?> - Billing Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">⚠️ Daftar Pelanggan dengan Risiko Churn</h4>
            </div>
            <div class="card-body">

                <!-- FIX #3: Tangkap pesan error jika seluruh batch gagal -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= esc($error) ?></div>
                    <a href="/churn-prediction" class="btn btn-primary">Kembali</a>
                <?php else: ?>

                    <!-- FIX #3: Tangkap error parsial (jika hanya beberapa pelanggan yang gagal) -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-warning">
                            <strong>⚠️ Perhatian:</strong> Beberapa pelanggan gagal diprediksi:
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $err): ?>
                                    <li>ID <?= esc($err['id_karyawan']) ?> (<?= esc($err['name']) ?>): <?= esc($err['error']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>ID Pelanggan</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Status Risiko</th>
                                    <th>Probabilitas Churn</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($results)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Tidak ada data pelanggan yang diprediksi hari ini.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($results as $row): ?>

                                        <?php
                                        // FIX #1: Gunakan key 'prediction' (asumsi 1 = Churn, 0 = Loyal)
                                        $isChurn = (isset($row['prediction']) && $row['prediction'] == 1);
                                        ?>

                                        <tr class="<?= $isChurn ? 'table-danger' : 'table-success' ?>">
                                            <td><?= $no++ ?></td>
                                            <!-- FIX #1: Gunakan key 'id_karyawan' -->
                                            <td><?= esc($row['id_karyawan']) ?></td>
                                            <td><?= esc($row['name']) ?></td>
                                            <td>
                                                <?php if ($isChurn): ?>
                                                    <span class="badge bg-danger">Berisiko Churn</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Loyal</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                // Format persentase agar rapi
                                                $prob = isset($row['probability']) ? (float)$row['probability'] : 0;
                                                echo number_format($prob, 2) . '%';
                                                ?>
                                                <!-- Opsional: Progress Bar Bootstrap agar visualnya lebih menarik -->
                                                <div class="progress mt-1" style="height: 5px;">
                                                    <div class="progress-bar <?= $isChurn ? 'bg-danger' : 'bg-success' ?>"
                                                        role="progressbar"
                                                        style="width: <?= min($prob, 100) ?>%"></div>
                                                </div>
                                            </td>
                                            <td>
                                                <!-- FIX #2: Ubah link menjadi tombol submit form (POST) -->
                                                <!-- Kita arahkan ke route predict-single dengan ID -->
                                                <form action="/churn-prediction/predict-single/<?= esc($row['id_karyawan']) ?>" method="POST">
                                                    <button type="submit" class="btn btn-sm btn-info text-white">Detail</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <a href="/churn-prediction" class="btn btn-primary">Prediksi Baru</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>