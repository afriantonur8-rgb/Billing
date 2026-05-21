<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Snoba Billing | Invoice Management</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/assets/css/admin.css') ?>">

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-receipt me-2"></i>Snoba Billing
            </a>

            <div class="ms-auto">
                <div class="dropdown">

                    <a href="#" class="user-dropdown d-flex align-items-center dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                        <img src="<?= base_url('public/assets/snoba.webp') ?>"
                            class="user-avatar me-2" alt="Admin">
                        <span class="text-white me-2 d-none d-md-inline">Admin User</span>
                        <i class="fas fa-chevron-down text-white" style="font-size: 0.75rem;"></i>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end mt-2">
                        <li><a class="dropdown-item" href="<?= base_url('admin/laporan') ?>">
                                <i class="fas fa-chart-bar me-2"></i>Laporan
                            </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('create') ?>">
                                <i class="fas fa-receipt me-2"></i>invoice
                            </a></li>
                        <li>
                        <li><a class="dropdown-item" href="<?= base_url('churn-prediction') ?>">
                                <i class="fa-solid fa-magnifying-glass-dollar"></i>Prediksi Churn
                            </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('customer_list') ?>">
                                <i class="fa-solid fa-magnifying-glass-dollar"></i>Daftar Pelanggan
                            </a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="#">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                    </ul>
                </div>
            </div>
    </nav>

    <!-- Content -->
    <div class="content-wrapper">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Invoice Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom">
                    <li class="breadcrumb-item"><a href="#"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="breadcrumb-item active">Invoice</li>
                </ol>
            </nav>
        </div>

        <!-- Stats Cards -->
        <div class="container py-5">
            <div class="stats-container">
                <div class="row g-4">

                    <div class="col-lg-3 col-md-6">
                        <a href="<?= site_url('admin/index?status=pending') ?>" class="filter-trigger text-decoration-none" data-filter="pending">
                            <div class="stats-card pending">
                                <div class="stats-header">
                                    <div class="stats-icon"><i class="fas fa-clock"></i></div>
                                    <div class="stats-trend trend-up"><i class="fas fa-arrow-up me-1"></i>12%</div>
                                </div>
                                <div class="stats-content">
                                    <h3><?= $stats['pending'] ?? 0 ?></h3>
                                    <div class="stats-label">Invoice Pending</div>
                                    <div class="stats-description">Menunggu review</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="<?= site_url('admin/index?status=confirmed') ?>" class="filter-trigger text-decoration-none" data-filter="lunas">
                            <div class="stats-card success">
                                <div class="stats-header">
                                    <div class="stats-icon"><i class="fas fa-check-circle"></i></div>
                                </div>
                                <div class="stats-content">
                                    <h3><?= $stats['confirmed'] ?? 0 ?></h3>
                                    <div class="stats-label">Invoice Lunas</div>
                                    <div class="stats-description">Pembayaran telah dikonfirmasi</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="<?= site_url('admin/index?status=rejected') ?>" class="filter-trigger text-decoration-none" data-filter="ditolak">
                            <div class="stats-card danger">
                                <div class="stats-header">
                                    <div class="stats-icon"><i class="fas fa-times-circle"></i></div>
                                </div>
                                <div class="stats-content">
                                    <h3><?= $stats['rejected'] ?? 0 ?></h3>
                                    <div class="stats-label">Invoice Ditolak </div>
                                    <div class="stats-description">Bukti bayar tidak sah/kurang jelas</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="<?= site_url('admin/index') ?>" class="filter-trigger text-decoration-none" data-filter="all">
                            <div class="stats-card info">
                                <div class="stats-header">
                                    <div class="stats-icon"><i class="fas fa-list"></i></div>
                                </div>
                                <div class="stats-content">
                                    <h3><?= array_sum($stats) ?></h3>
                                    <div class="stats-label">Semua Invoice</div>
                                    <div class="stats-description">Tampilkan semua</div>
                                </div>
                            </div>
                        </a>
                    </div><br>

                    <!-- Invoice List -->
                    <div class="invoice-list-card">
                        <div class="card-header-custom">
                            <h3><i class="fas fa-list me-2"></i>Daftar Invoice</h3>
                            <select class="filter-select" id="filterPaket" onchange="handleFilterChange(this)">
                                <option value="all">Semua Paket</option>
                                <option value="elite" <?= ($currentPaketFilter ?? '') == 'elite' ? 'selected' : '' ?>>Paket Elite</option>
                                <option value="pro"> <?= ($currentPaketFilter ?? '') == 'pro' ? 'selected' : '' ?>Paket Pro</option>
                            </select>
                        </div>

                        <div class="p-3">
                            <!-- Search Bar -->
                            <div class="search-wrapper">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" class="search-input" placeholder="Cari invoice, nama perusahaan, atau nomor invoice...">
                            </div>

                            <!-- Invoice Item 1 -->
                            <?php foreach ($invoices as $invoice): ?>
                                <div class="invoice-item">
                                    <div class="row">
                                        <div class="col-lg-9 col-md-8">
                                            <div class="d-flex align-items-center flex-wrap">
                                                <h5 class="company-name mb-0 me-2"><?= esc($invoice['nama_perusahaan'] ?? 'Perusahaan Tidak Ditemukan') ?></h5>
                                                <?php

                                                $paymentStatus = $invoice['status_pembayaran'] ?? 'pending';

                                                $statusClass = 'badge-warning-custom';
                                                $statusIcon  = 'fas fa-clock';
                                                $statusText  = 'Menunggu Review';

                                                if ($paymentStatus == 'paid' || $paymentStatus == 'confirmed') {
                                                    $statusClass = 'badge-success-custom';
                                                    $statusIcon  = 'fas fa-check-circle';
                                                    $statusText  = 'Lunas';
                                                } elseif ($paymentStatus == 'rejected') {
                                                    $statusClass = 'badge-danger-custom';
                                                    $statusIcon  = 'fas fa-times-circle';
                                                    $statusText  = 'Ditolak';
                                                }
                                                ?>
                                                <span class="badge-custom <?= $statusClass ?>">
                                                    <i class="<?= $statusIcon ?> me-1"></i><?= $statusText ?>
                                                </span>
                                            </div>

                                            <div class="invoice-details">
                                                <div class="detail-item">
                                                    <label>Invoice Number</label>
                                                    <p><?= esc($invoice['nomor_invoice']) ?></p>
                                                </div>
                                                <div class="detail-item">
                                                    <label>Jumlah</label>
                                                    <p class="amount">Rp <?= number_format($invoice['total_harga'], 0, ',', '.') ?></p>
                                                </div>
                                                <div class="detail-item">
                                                    <label>Paket</label>
                                                    <p><?= esc($invoice['tipe_paket']) ?></p>
                                                </div>
                                                <div class="detail-item">
                                                    <label>Tanggal Submit</label>
                                                    <p><?= date('d M Y', strtotime($invoice['tanggal_invoice'])) ?></p>
                                                </div>
                                            </div>

                                            <div class="note-box">
                                                <strong><i class="fas fa-info-circle me-1"></i>Catatan:</strong>
                                                <?= esc($invoice['deskripsi_paket']) ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-md-4 d-flex align-items-center justify-content-end">
                                            <div class="action-buttons">
                                                <a href="<?= site_url('review/' . $invoice['id_invoice']) ?>" class="btn btn-custom btn-review">
                                                    <i class="fas fa-eye"></i> Review
                                                </a>
                                                <a href="<?= site_url('invoice/' . esc(strtolower($invoice['tipe_paket']), 'url') . '/' . $invoice['id_invoice']) ?>" class="btn btn-custom btn-download">
                                                    <i class="fas fa-download"></i> Download invoice
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Footer -->
                            <footer class="footer-custom">
                                <p class="mb-0">
                                    <strong>Snoba Billing System</strong> © 2025 • Version 1.0.0
                                </p>
                            </footer>

                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

                            <script>
                                src = "https://code.jquery.com/jquery-3.6.0.min.js"

                                document.addEventListener('DOMContentLoaded', function() {

                                    if (typeof bootstrap !== 'undefined') {
                                        console.log("Bootstrap siap!");
                                    } else {
                                        console.error("Bootstrap JS belum termuat!");
                                    }
                                });

                                // --- Kode JavaScript Anda yang lain di bawah ini ---
                                function filterInvoices(status) {
                                    console.log('Filter by status:', status);
                                    alert(`Filter invoice dengan status: ${status}`);
                                }

                                function filterInvoices(status) {
                                    console.log('Filter by status:', status);
                                    // Di sini Anda bisa tambahkan logika filter berdasarkan status
                                    alert(`Filter invoice dengan status: ${status}`);
                                }



                                function handleFilterChange(selectElement) {
                                    const selectedPaket = selectElement.value;

                                    const currentUrl = new URL(window.location.href);
                                    const params = new URLSearchParams(currentUrl.search);

                                    if (selectedPaket && selectedPaket !== 'all') {
                                        params.set('paket', selectedPaket);
                                    } else {
                                        params.delete('paket');
                                    }

                                    const newUrl = currentUrl.pathname + '?' + params.toString();

                                    window.location.href = newUrl;
                                }

                                function reviewInvoice(invoiceNumber) {
                                    console.log('Review invoice:', invoiceNumber);
                                    alert(`Review invoice: ${invoiceNumber}`);
                                }

                                function downloadInvoice(invoiceNumber) {
                                    console.log('Download invoice:', invoiceNumber);
                                    alert(`Download invoice: ${invoiceNumber}`);
                                }

                                document.querySelector('.search-input').addEventListener('input', function(e) {
                                    const searchTerm = e.target.value.toLowerCase();
                                    console.log('Searching for:', searchTerm);
                                });
                            </script>
</body>

</html>