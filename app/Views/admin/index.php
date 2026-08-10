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

    <style>
        /* Custom Pagination Styles for default_full template */
        .pagination-wrapper {
            margin-top: 30px;
            padding: 20px;
            background: #F9FAFB;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
        }

        .pagination-info {
            text-align: center;
            color: #6B7280;
            font-size: 14px;
            margin-bottom: 15px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
        }

        .pagination-info strong {
            color: #4F46E5;
        }

        .pagination {
            gap: 5px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 0;
        }

        .pagination .page-item .page-link {
            color: #4F46E5;
            border: 1px solid #E5E7EB;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            background: white;
            font-size: 14px;
            font-weight: 500;
        }

        .pagination .page-item .page-link:hover {
            background: #EEF2FF;
            border-color: #4F46E5;
            color: #4F46E5;
            transform: translateY(-1px);
        }

        .pagination .page-item.active .page-link {
            background: #4F46E5;
            border-color: #4F46E5;
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .pagination .page-item.active .page-link:hover {
            background: #4338CA;
            border-color: #4338CA;
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #9CA3AF;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .pagination .page-item.disabled .page-link:hover {
            background: white;
            border-color: #E5E7EB;
            transform: none;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .loading-spinner .spinner-border {
            color: #4F46E5;
        }

        .filter-select {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            background: white;
            color: #1F2937;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-select:hover {
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .filter-select:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 48px;
            color: #D1D5DB;
            margin-bottom: 20px;
        }

        .empty-state h5 {
            color: #6B7280;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #9CA3AF;
        }
    </style>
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
                                <i class="fas fa-receipt me-2"></i>Invoice
                            </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('churn-prediction') ?>">
                                <i class="fa-solid fa-magnifying-glass-dollar me-2"></i>Prediksi Churn
                            </a></li>
                        <li><a class="dropdown-item" href="<?= base_url('customer_list') ?>">
                                <i class="fa-solid fa-users me-2"></i>Daftar Pelanggan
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
        </div>
    </nav>

    <!-- Content -->
    <div class="content-wrapper">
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
                        <a href="<?= site_url('admin/index?status=confirmed') ?>" class="filter-trigger text-decoration-none" data-filter="confirmed">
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
                        <a href="<?= site_url('admin/index?status=rejected') ?>" class="filter-trigger text-decoration-none" data-filter="rejected">
                            <div class="stats-card danger">
                                <div class="stats-header">
                                    <div class="stats-icon"><i class="fas fa-times-circle"></i></div>
                                </div>
                                <div class="stats-content">
                                    <h3><?= $stats['rejected'] ?? 0 ?></h3>
                                    <div class="stats-label">Invoice Ditolak</div>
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
                                    <h3><?= $stats['total'] ?? 0 ?></h3>
                                    <div class="stats-label">Semua Invoice</div>
                                    <div class="stats-description">Tampilkan semua</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <br>

                <!-- Invoice List -->
                <div class="invoice-list-card">
                    <div class="card-header-custom">
                        <h3><i class="fas fa-list me-2"></i>Daftar Invoice</h3>
                        <div class="d-flex gap-2">
                            <select class="filter-select" id="filterPaket" onchange="handleFilterChange(this)">
                                <option value="all" <?= ($currentPaketFilter ?? '') == 'all' ? 'selected' : '' ?>>Semua Paket</option>
                                <option value="elite" <?= ($currentPaketFilter ?? '') == 'elite' ? 'selected' : '' ?>>Paket Elite</option>
                                <option value="pro" <?= ($currentPaketFilter ?? '') == 'pro' ? 'selected' : '' ?>>Paket Pro</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-3">
                        <!-- Search Bar -->
                        <div class="search-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" class="search-input" id="searchInput" value="<?= esc($searchTerm ?? '') ?>" placeholder="Cari invoice, nama perusahaan, atau nomor invoice...">
                        </div>

                        <!-- Loading Spinner -->
                        <div class="loading-spinner" id="loadingSpinner">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Memuat data...</p>
                        </div>

                        <!-- Invoice Items -->
                        <div id="invoiceList">
                            <?php if (!empty($invoices)): ?>
                                <?php foreach ($invoices as $invoice): ?>
                                    <div class="invoice-item">
                                        <div class="row">
                                            <div class="col-lg-9 col-md-8">
                                                <div class="d-flex align-items-center flex-wrap">
                                                    <h5 class="company-name mb-0 me-2"><?= esc($invoice['nama_perusahaan'] ?? 'Perusahaan Tidak Ditemukan') ?></h5>
                                                    <?php
                                                    $paymentStatus = $invoice['status_pembayaran'] ?? 'pending';
                                                    $statusClass   = 'badge-warning-custom';
                                                    $statusIcon    = 'fas fa-clock';
                                                    $statusText    = 'Menunggu Review';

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
                                                        <p class="amount">Rp <?= number_format($invoice['total_harga'] ?? 0, 0, ',', '.') ?></p>
                                                    </div>
                                                    <div class="detail-item">
                                                        <label>Paket</label>
                                                        <p><?= esc($invoice['tipe_paket'] ?? '-') ?></p>
                                                    </div>
                                                    <div class="detail-item">
                                                        <label>Tanggal Submit</label>
                                                        <p><?= isset($invoice['tanggal_invoice']) ? date('d M Y', strtotime($invoice['tanggal_invoice'])) : '-' ?></p>
                                                    </div>
                                                </div>

                                                <div class="note-box">
                                                    <strong><i class="fas fa-info-circle me-1"></i>Catatan:</strong>
                                                    <?= esc($invoice['deskripsi_paket'] ?? 'Tidak ada catatan') ?>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-4 d-flex align-items-center justify-content-end">
                                                <div class="action-buttons">
                                                    <a href="<?= site_url('review/' . $invoice['id_invoice']) ?>" class="btn btn-custom btn-review">
                                                        <i class="fas fa-eye"></i> Review
                                                    </a>
                                                    <a href="<?= site_url('invoice/' . esc(strtolower($invoice['tipe_paket'] ?? ''), 'url') . '/' . $invoice['id_invoice']) ?>" class="btn btn-custom btn-download">
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h5>Tidak ada data invoice</h5>
                                    <p>Belum ada invoice yang terdaftar</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- PAGINATION -->
                        <?php if (isset($pager) && $pager->getTotal() > 0): ?>
                            <div class="pagination-wrapper">
                                <div class="pagination-info">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Menampilkan <strong><?= count($invoices ?? []) ?></strong> dari <strong><?= $stats['total'] ?? $pager->getTotal() ?></strong> data
                                    (Halaman <strong><?= $currentPage ?? 1 ?></strong> dari <strong><?= $pager->getPageCount() ?></strong>)
                                </div>

                                <div class="d-flex justify-content-end my-3">
                                    <?= $pager->setPath('admin/index')->links('default', 'default_full') ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Footer -->
                        <footer class="footer-custom">
                            <p class="mb-0">
                                <strong>Snoba Billing System</strong> © 2025 • Version 1.0.0
                            </p>
                        </footer>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.handleFilterChange = function(selectElement) {
                const selectedPaket = selectElement.value;
                const currentUrl = new URL(window.location.href);
                const params = new URLSearchParams(currentUrl.search);

                params.set('page', '1');

                if (selectedPaket && selectedPaket !== 'all') {
                    params.set('paket', selectedPaket);
                } else {
                    params.delete('paket');
                }

                showLoading();
                window.location.href = currentUrl.pathname + '?' + params.toString();
            };

            const searchInput = document.getElementById('searchInput');
            let searchTimeout;

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        const searchTerm = e.target.value.trim();
                        const currentUrl = new URL(window.location.href);
                        const params = new URLSearchParams(currentUrl.search);

                        params.set('page', '1');

                        if (searchTerm.length >= 2) {
                            params.set('search', searchTerm);
                        } else if (searchTerm.length === 0) {
                            params.delete('search');
                        }

                        showLoading();
                        window.location.href = currentUrl.pathname + '?' + params.toString();
                    }, 500);
                });
            }

            document.querySelectorAll('.filter-trigger').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = new URL(this.href);
                    const params = new URLSearchParams(url.search);
                    params.set('page', '1');
                    url.search = params.toString();
                    showLoading();
                    window.location.href = url.toString();
                });
            });

            function showLoading() {
                const spinner = document.getElementById('loadingSpinner');
                const invoiceList = document.getElementById('invoiceList');
                if (spinner) spinner.style.display = 'block';
                if (invoiceList) invoiceList.style.opacity = '0.5';
            }
        });
    </script>
</body>

</html>