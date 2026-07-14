<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Invoice & Pendapatan - Snoba Billing</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="<?= base_url('public/assets/css/laporan.css') ?>">

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a href="<?= site_url('admin/index') ?>" class="btn btn-light btn-sm rounded-pill floating-back-bootstrap">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a class="navbar-brand" href="#">
                <i class="fas fa-chart-bar me-2"></i>Snoba Analytics
            </a>
        </div>
    </nav>

    <!-- Content -->
    <div class="content-wrapper">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Analisis Invoice & Pendapatan</h1>
            <p class="text-muted">Dashboard analisis performa invoice dan pendapatan bisnis</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-grid">
                <div>
                    <label class="form-label">Periode</label>
                    <select class="form-select" id="periodFilter">
                        <option value="30days" selected>Bulan Ini</option>
                        <option value="year">Tahun Ini</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Status Invoice</label>
                    <select class="form-select" id="statusFilter">
                        <option value="all">Semua Status</option>
                        <option value="paid">Lunas</option>
                        <option value="pending">Pending</option>
                        <option value="overdue">Jatuh Tempo</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Paket Layanan</label>
                    <select class="form-select" id="packageFilter">
                        <option value="all">Semua Paket</option>
                        <option value="pro">Pro</option>
                        <option value="elite">Elite</option>
                        <option value="enterprise">Enterprise</option>
                    </select>
                </div>
                <div class="d-flex align-items-end">
                    <button class="btn btn-primary w-100" onclick="applyFilters()">
                        <i class="fas fa-filter me-2"></i>Terapkan Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stats-card primary">
                <div class="stats-value">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></div>
                <div class="stats-label">Total Pendapatan Masuk</div>
            </div>
            <div class="stats-card success">
                <a href="<?= site_url('admin/index?status=confirmed') ?>" style="text-decoration: none; color: inherit;">
                    <div class="stats-content">
                        <div class="stats-value"><?= $jumlah_lunas ?? 0 ?></div>
                        <div class="stats-label">Invoice Lunas</div>
                    </div>
                </a>
            </div>
            <div class="stats-card warning">
                <div class="stats-value"><?= $jumlah_pending; ?></div>
                <div class="stats-label">Invoice Belum Bayar</div>
            </div>
            <div class="stats-card info">
                <div class="stats-value"><?= $klien_aktif ?? 0 ?></div>
                <div class="stats-label">Klien Aktif</div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-grid">
            <!-- Main Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Trend Pendapatan Bulanan</h3>
                    <select class="form-select form-select-sm" style="width: auto;">
                        <option>2024</option>
                        <option>2023</option>
                        <option>2022</option>
                    </select>
                </div>
                <canvas id="revenueChart" height="300"></canvas>
            </div>

            <!-- Pie Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Distribusi Paket</h3>
                </div>
                <canvas id="packageChart" height="300"></canvas>
            </div>
        </div>

        <!-- Export Section -->
        <div class="export-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-1">Export Laporan Analisis</h5>
                    <p class="text-muted mb-0">Download laporan lengkap dalam format PDF atau Excel</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn-export me-2">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </button>
                    <button class="btn-export">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Revenue Trend Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Pendapatan (Juta Rupiah)',
                        data: [45, 52, 38, 65, 72, 68, 75, 82, 78, 85, 92, 98],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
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
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Package Distribution Chart
            const packageCtx = document.getElementById('packageChart').getContext('2d');

            const dbLabels = <?php echo $package_labels ?? '[]'; ?>;
            const dbCounts = <?php echo $package_counts ?? '[]'; ?>;

            new Chart(packageCtx, {
                type: 'doughnut',
                data: {
                    // 3. Gunakan variabel hasil parsing database
                    labels: dbLabels,
                    datasets: [{
                        data: dbCounts,
                        backgroundColor: [
                            '#10b981', // Hijau untuk paket pertama
                            '#6366f1', // Biru untuk paket kedua
                            '#8b5cf6', // Ungu untuk paket ketiga
                            '#f59e0b', // Kuning/Oranye jika ada paket keempat
                            '#ef4444' // Merah jika ada paket kelima
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        // Tambahan: Menampilkan label nilai asli saat hover
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    return ` ${label}: ${value} Unit`;
                                }
                            }
                        }
                    },
                    // Membuat doughnut sedikit lebih tipis (opsional)
                    cutout: '70%'
                }
            });
            // Invoice Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'bar',
                data: {
                    labels: ['Lunas', 'Pending', 'Jatuh Tempo', 'Ditolak'],
                    datasets: [{
                        label: 'Jumlah Invoice',
                        data: [156, 24, 8, 3],
                        backgroundColor: [
                            '#10b981',
                            '#f59e0b',
                            '#ef4444',
                            '#6b7280'
                        ],
                        borderWidth: 0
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
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // KPI Chart
            const kpiCtx = document.getElementById('kpiChart').getContext('2d');
            new Chart(kpiCtx, {
                type: 'radar',
                data: {
                    labels: ['Collection Rate', 'Growth', 'Avg Payment Time', 'Customer Satisfaction', 'Revenue Target'],
                    datasets: [{
                        label: 'Current Period',
                        data: [92, 85, 75, 88, 95],
                        backgroundColor: 'rgba(99, 102, 241, 0.2)',
                        borderColor: '#6366f1',
                        borderWidth: 2,
                        pointBackgroundColor: '#6366f1'
                    }, {
                        label: 'Previous Period',
                        data: [85, 78, 82, 80, 87],
                        backgroundColor: 'rgba(139, 92, 246, 0.2)',
                        borderColor: '#8b5cf6',
                        borderWidth: 2,
                        pointBackgroundColor: '#8b5cf6'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        r: {
                            angleLines: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            pointLabels: {
                                font: {
                                    size: 11
                                }
                            },
                            min: 0,
                            max: 100
                        }
                    }
                }
            });
        });

        // Filter Functions
        function applyFilters() {
            const period = document.getElementById('periodFilter').value;
            const status = document.getElementById('statusFilter').value;
            const package = document.getElementById('packageFilter').value;

            console.log('Applying filters:', {
                period,
                status,
                package
            });
            // Implement filter logic here
            alert('Filter diterapkan: ' + period + ' - ' + status + ' - ' + package);
        }

        // Export Functions
        function exportPDF() {
            alert('Exporting to PDF...');
            // Implement PDF export logic
        }

        function exportExcel() {
            alert('Exporting to Excel...');
            // Implement Excel export logic
        }
    </script>
</body>

</html>