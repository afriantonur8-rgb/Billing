<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> - SNOBA HRIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .detail-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(45deg);
        }

        .company-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary);
            font-weight: bold;
            margin-right: 20px;
        }

        .info-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .card-title {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #555;
        }

        .info-value {
            color: #333;
            text-align: right;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-expired {
            background: #f8d7da;
            color: #721c24;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-draft {
            background: #e2e3e5;
            color: #383d41;
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            .company-logo {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="detail-container">
        <div class="header-section">
            <div class="d-flex align-items-center header-content">
                <div class="company-logo">
                    <?= substr(esc($detail['nama_perusahaan']), 0, 2) ?>
                </div>
                <div class="flex-grow-1">
                    <h1 class="mb-2"><?= esc($detail['nama_perusahaan']) ?></h1>
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-id-card me-2"></i>ID: <?= esc($detail['id_karyawan']) ?>
                        | <i class="fas fa-industry me-2"></i><?= esc($detail['industri'] ?? 'N/A') ?>
                    </p>
                </div>
                <div class="text-end">
                    <div class="status-badge status-active">
                        <i class="fas fa-circle me-1"></i> Active
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="info-card">
                    <h3 class="card-title"><i class="fas fa-building"></i> Informasi Perusahaan</h3>
                    <div class="info-grid">
                        <div class="info-item"><span class="info-label">Nama:</span><span class="info-value"><?= esc($detail['nama_perusahaan']) ?></span></div>
                        <div class="info-item"><span class="info-label">ID:</span><span class="info-value"><?= esc($detail['id_karyawan']) ?></span></div>
                        <div class="info-item"><span class="info-label">PIC:</span><span class="info-value"><?= esc($detail['nama_pic'] ?? '-') ?></span></div>
                        <div class="info-item"><span class="info-label">Jabatan:</span><span class="info-value"><?= esc($detail['jabatan_pic'] ?? '-') ?></span></div>
                        <div class="info-item"><span class="info-label">Telepon:</span><span class="info-value"><?= esc($detail['telepon_perusahaan']) ?></span></div>
                        <div class="info-item"><span class="info-label">Email:</span><span class="info-value"><?= esc($detail['email_perusahaan']) ?></span></div>
                        <div class="info-item"><span class="info-label">Alamat:</span><span class="info-value"><?= esc($detail['alamat_perusahaan']) ?></span></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="info-card">
                    <h3 class="card-title"><i class="fas fa-file-invoice"></i> Informasi Invoice</h3>
                    <div class="info-grid">
                        <div class="info-item"><span class="info-label">No. Invoice:</span><span class="info-value"><?= esc($detail['nomor_invoice']) ?></span></div>
                        <div class="info-item"><span class="info-label">Tgl. Invoice:</span><span class="info-value"><?= date('d M Y', strtotime($detail['tanggal_invoice'])) ?></span></div>
                        <div class="info-item"><span class="info-label">Jatuh Tempo:</span><span class="info-value"><?= date('d M Y', strtotime($detail['tanggal_jatuh_tempo'])) ?></span></div>
                        <div class="info-item"><span class="info-label">Paket:</span><span class="info-value"><?= esc($detail['tipe_paket']) ?></span></div>
                        <div class="info-item"><span class="info-label">Periode:</span><span class="info-value"><?= esc($detail['periode_langganan']) ?> Bulan</span></div>
                        <div class="info-item"><span class="info-label">Harga/Bulan:</span><span class="info-value">Rp <?= number_format($detail['harga_per_bulan'], 0, ',', '.') ?></span></div>
                        <div class="info-item"><span class="info-label">Subtotal:</span><span class="info-value">Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></span></div>
                        <?php if ($detail['discount_amount'] > 0): ?>
                        <div class="info-item"><span class="info-label">Diskon (<?= $detail['discount_percentage'] ?>%):</span><span class="info-value text-success">- Rp <?= number_format($detail['discount_amount'], 0, ',', '.') ?></span></div>
                        <?php endif; ?>
                        <?php if ($detail['pajak_amount'] > 0): ?>
                        <div class="info-item"><span class="info-label">Pajak (<?= $detail['pajak_percentage'] ?>%):</span><span class="info-value">+ Rp <?= number_format($detail['pajak_amount'], 0, ',', '.') ?></span></div>
                        <?php endif; ?>
                        <div class="info-item" style="border-top: 2px solid #667eea; padding-top: 15px;"><span class="info-label fw-bold">Total:</span><span class="info-value fw-bold text-primary fs-5">Rp <?= number_format($detail['total_harga'], 0, ',', '.') ?></span></div>
                    </div>
                </div>

                <div class="info-card">
                    <h3 class="card-title"><i class="fas fa-credit-card"></i> Informasi Pembayaran</h3>
                    <?php if (!empty($detail['pid_pembayaran'])): ?>
                        <div class="info-grid">
                            <div class="info-item"><span class="info-label">Status:</span><span class="info-value"><span class="status-badge status-<?= esc($detail['status_pembayaran']) ?>"><?= ucfirst(esc($detail['status_pembayaran'])) ?></span></span></div>
                            <div class="info-item"><span class="info-label">Metode:</span><span class="info-value"><?= esc($detail['metode_pembayaran']) ?></span></div>
                            <div class="info-item"><span class="info-label">Nominal:</span><span class="info-value fw-bold">Rp <?= number_format($detail['nominal_bayar'], 0, ',', '.') ?></span></div>
                            <div class="info-item"><span class="info-label">Tgl. Bayar:</span><span class="info-value"><?= date('d M Y', strtotime($detail['tanggal_bayar'])) ?></span></div>
                            </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                            <p class="text-muted">Belum ada data pembayaran</p>
                            <a href="<?= site_url('pembayaran' . $detail['id_invoice']) ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Pembayaran
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>