<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Risiko Churn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">⚠️ Daftar Pelanggan dengan Risiko Churn</h4>
            </div>
            <div class="card-body">
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                    <a href="/churn-prediction" class="btn btn-primary">Kembali</a>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Risiko Churn</th>
                                    <th>Probabilitas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($results)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada data pelanggan</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($results as $row): ?>
                                        <tr class="<?= $row['churn_risk'] == 1 ? 'table-danger' : 'table-success' ?>">
                                            <td><?= $row['user_id'] ?></td>
                                            <td><?= $row['name'] ?></td>
                                            <td>
                                                <?php if($row['churn_risk'] == 1): ?>
                                                    <span class="badge bg-danger">Berisiko Churn</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Loyal</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $row['probability'] ?></td>
                                            <td>
                                                <a href="/churn-prediction/predict/<?= $row['user_id'] ?>" 
                                                   class="btn btn-sm btn-info">Detail</a>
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