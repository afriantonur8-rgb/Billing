<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Invoice Baru - SNOBA HRIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS Anda tidak berubah, tetap sama */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-body {
            padding: 30px;
        }

        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e9ecef;
        }

        .section-title {
            color: #667eea;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .package-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .package-card.selected {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .package-card:hover {
            border-color: #667eea;
        }

        .price-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-top: 15px;
        }

        .feature-list li {
            padding: 5px 0;
            color: #555;
        }

        .feature-list li::before {
            content: "✓";
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .summary-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }

        .price-display {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
        }

        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #6c757d;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .step.active {
            background: #667eea;
            color: white;
        }

        .step-line {
            flex: 1;
            height: 3px;
            background: #e9ecef;
            margin: 0 10px;
            transition: background 0.3s ease;
        }

        .step-line.active {
            background: #667eea;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .custom-input-group {
            margin-top: 10px;
            display: none;
        }

        .period-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .period-option {
            flex: 1;
            min-width: 100px;
            text-align: center;
            padding: 10px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .period-option.active {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .discount-badge {
            background: #28a745;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 5px;
        }

        .calculation-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 5px 0;
        }

        .calculation-row.discount {
            color: #28a745;
            font-weight: 600;
        }

        .calculation-row.total {
            border-top: 2px solid #dee2e6;
            padding-top: 12px;
            margin-top: 8px;
            font-weight: 700;
            font-size: 1.1rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-container">
                    <div class="form-header">
                        <h1><i class="fas fa-file-invoice me-2"></i>Buat Invoice Baru</h1>
                        <p class="mb-0">Lengkapi data untuk membuat invoice baru</p>
                    </div>

                    <div class="step-indicator">
                        <div class="step active">1</div>
                        <div class="step-line"></div>
                        <div class="step">2</div>
                        <div class="step-line"></div>
                        <div class="step">3</div>
                    </div>

                    <div class="form-body">
                        <form id="invoiceForm" method="POST" action="<?= base_url('store') ?>" enctype="multipart/form-data">
                            <?= csrf_field() ?>

                            <input type="hidden" name="id_karyawan" id="id_karyawan">
                            <input type="hidden" name="tipe_paket" id="tipe_paket">
                            <input type="hidden" name="deskripsi_paket" id="deskripsi_paket"> <input type="hidden" name="periode_langganan" id="periode_langganan">
                            <input type="hidden" name="harga_per_bulan" id="harga_per_bulan"> <input type="hidden" name="total_harga" id="total_harga">
                            <input type="hidden" name="pajak_percentage" id="pajak_hidden"> <input type="hidden" name="discount_percentage" id="discount_hidden"> <input type="hidden" name="tanggal_mulai" id="tanggal_mulai">
                            <input type="hidden" name="tanggal_berakhir" id="tanggal_berakhir">
                            <div class="form-step active" id="step1">
                                <div class="form-section">
                                    <h3 class="section-title"><i class="fas fa-user me-2"></i>Informasi Karyawan</h3>
                                    <div class="form-grid">
                                        <div class="mb-3">
                                            <label for="select_karyawan" class="form-label">Pilih Karyawan *</label>
                                            <select class="form-select" id="select_karyawan" name="id_karyawan" required>
                                                <option value="">Pilih Karyawan</option>
                                                <?php if (!empty($list_karyawan)) : ?>
                                                    <?php foreach ($list_karyawan as $karyawan) : ?>
                                                        <option value="<?= esc($karyawan['id_karyawan']) ?>" data-perusahaan="<?= esc($karyawan['nama_perusahaan']) ?>">
                                                            <?= esc($karyawan['nama_pic']) ?> (<?= esc($karyawan['nama_perusahaan']) ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php else : ?>
                                                    <option value="">Data tidak ditemukan</option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class=" mb-3">
                                            <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                                            <input type="text" class="form-control" id="nama_perusahaan" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-section">
                                    <h3 class="section-title"><i class="fas fa-calendar me-2"></i>Periode Langganan</h3>
                                    <div class="period-selector">
                                        <div class="period-option active" data-period="1">
                                            <div>1 Bulan</div>
                                            <small class="text-muted">Standar</small>
                                        </div>
                                        <div class="period-option" data-period="12">
                                            <div>12 Bulan</div>
                                            <small class="text-muted">Hemat 20%</small>
                                        </div>
                                        <div class="period-option" data-period="custom">
                                            <div>Custom</div>
                                            <small class="text-muted">Flexible</small>
                                        </div>
                                    </div>
                                    <div class="custom-input-group" id="customPeriodInput">
                                        <label for="periode_custom" class="form-label">Jumlah Bulan</label>
                                        <input type="number" class="form-control" id="periode_custom" min="1" max="60" placeholder="Masukkan jumlah bulan">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <a href="<?= site_url('admin/index') ?>" class="btn btn-primary">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali ke dashboard
                                    </a>

                                    <button type="button" class="btn btn-primary" onclick="nextStep(2)">Lanjutkan</button>
                                </div>
                            </div>

                            <div class="form-step" id="step2">
                                <div class="form-section">
                                    <h3 class="section-title"><i class="fas fa-box me-2"></i>Pilih Paket Layanan</h3>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="package-card" data-paket="Pro" data-harga="4999">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="paket_radio" value="Pro" id="paketPro" required>
                                                    <label class="form-check-label fw-bold" for="paketPro">Paket Pro</label>
                                                </div>
                                                <div class="mt-2">
                                                    <span class="price-amount">Rp 4.999</span>
                                                </div>
                                                <small class="text-muted">per bulan</small>
                                                <p class="mt-2 mb-3">Cocok untuk UKM yang memulai digitalisasi HR</p>
                                                <ul class="feature-list">
                                                    <li>Absensi Android & iOS</li>
                                                    <li>Absensi lokasi GPS</li>
                                                    <li>Manajemen Karyawan</li>
                                                    <li>Cuti & izin</li>
                                                    <li>Payroll</li>
                                                    <li>Jadwal & Shift kerja</li>
                                                    <li>Lembur & THR</li>
                                                    <li>Support 24/7</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="package-card" data-paket="Elite" data-harga="7999">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="paket_radio" value="Elite" id="paketElite">
                                                    <label class="form-check-label fw-bold" for="paketElite">Paket Elite</label>
                                                    <span class="badge bg-warning ms-2">POPULAR</span>
                                                </div>
                                                <div class="mt-2">
                                                    <span class="price-amount">Rp 7.999</span>
                                                </div>
                                                <small class="text-muted">per bulan</small>
                                                <p class="mt-2 mb-3">Solusi lengkap untuk perusahaan berkembang</p>
                                                <ul class="feature-list">
                                                    <li>Semua Fitur Pro</li>
                                                    <li>PPH21 & GPS</li>
                                                    <li>Custom Tunjangan & Potongan</li>
                                                    <li>Bonus Upah</li>
                                                    <li>Approval cuti & izin bertingkat</li>
                                                    <li>Reimbursement</li>
                                                    <li>Laporan Lapangan</li>
                                                    <li>Tukar Shift & Oper Shift</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="custom-input-group" id="customPackageInput">
                                        <div class="mb-3">
                                            <label for="harga_custom" class="form-label">Harga Custom per Bulan (Rp)</label>
                                            <input type="number" class="form-control" id="harga_custom" min="0" placeholder="Masukkan harga per bulan">
                                        </div>
                                        <div class="mb-3">
                                            <label for="nama_paket_custom" class="form-label">Nama Paket Custom</label>
                                            <input type="text" class="form-control" id="nama_paket_custom" placeholder="Masukkan nama paket custom">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-section">
                                    <h3 class="section-title"><i class="fas fa-calendar-alt me-2"></i>Periode Aktif</h3>
                                    <div class="form-grid">
                                        <div class="mb-3">
                                            <label for="input_tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                                            <input type="date" class="form-control" id="input_tanggal_mulai" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="input_tanggal_berakhir" class="form-label">Tanggal Berakhir</label>
                                            <input type="date" class="form-control" id="input_tanggal_berakhir" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(1)">Kembali</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(3)">Lanjutkan</button>
                                </div>
                            </div>

                            <div class="form-step" id="step3">
                                <div class="form-section">
                                    <h3 class="section-title"><i class="fas fa-calculator me-2"></i>Rincian Harga</h3>
                                    <div class="form-grid">
                                        <div class="mb-3">
                                            <label for="input_pajak" class="form-label">Pajak (%)</label>
                                            <input type="number" class="form-control" id="input_pajak" value="0" min="0" max="100" step="0.1">
                                        </div>
                                        <div class="mb-3">
                                            <label for="input_discount" class="form-label">Diskon (%)</label>
                                            <input type="number" class="form-control" id="input_discount" value="0" min="0" max="100" step="0.1">
                                        </div>
                                    </div>
                                </div>

                                <div class="summary-card">
                                    <h5 class="mb-3">Ringkasan Invoice</h5>
                                    <div class="calculation-row">
                                        <span>Paket:</span>
                                        <span id="summaryPackage">-</span>
                                    </div>
                                    <div class="calculation-row">
                                        <span>Periode:</span>
                                        <span id="summaryPeriod">-</span>
                                    </div>
                                    <div class="calculation-row">
                                        <span>Harga Dasar:</span>
                                        <span id="summaryBasePrice">Rp 0</span>
                                    </div>
                                    <div class="calculation-row">
                                        <span>Diskon Periode:</span>
                                        <span id="summaryPeriodDiscount">- Rp 0</span>
                                    </div>
                                    <div class="calculation-row">
                                        <span>Subtotal:</span>
                                        <span id="summarySubtotal">Rp 0</span>
                                    </div>
                                    <div class="calculation-row">
                                        <span>Pajak (<span id="taxRate">0</span>%):</span>
                                        <span id="summaryTax">Rp 0</span>
                                    </div>
                                    <div class="calculation-row discount">
                                        <span>Diskon (<span id="discountRate">0</span>%):</span>
                                        <span id="summaryDiscount">- Rp 0</span>
                                    </div>
                                    <div class="calculation-row total">
                                        <strong>Total:</strong>
                                        <strong id="summaryTotal" class="price-display">Rp 0</strong>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(2)">Kembali</button>
                                    <button type="submit" class="btn btn-submit btn-success">
                                        <i class="fas fa-paper-plane me-2"></i>Buat Invoice
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('public/js/create.js') ?>"></script>

</body>

</html>