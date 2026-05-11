<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pembayaran - SNOBA HRIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-body {
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .card-header {
            background: white;
            border-bottom: 2px solid #f0f0f0;
            padding: 20px 25px;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body {
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .invoice-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-label {
            font-weight: 600;
            color: #555;
        }

        .info-value {
            color: #333;
            text-align: right;
        }

        .file-upload {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: var(--primary);
            background: #f8f9ff;
        }

        .file-upload.dragover {
            border-color: var(--primary);
            background: #f0f4ff;
        }

        .file-preview {
            margin-top: 15px;
            text-align: center;
        }

        .file-preview img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .required-field::after {
            content: " *";
            color: var(--danger);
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

            .form-container {
                margin: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="form-container">
            <!-- Header -->
            <div class="form-header">
                <h1><i class="fas fa-credit-card me-2"></i>Tambah Data Pembayaran</h1>
                <p class="mb-0">Lengkapi form berikut untuk menambahkan data pembayaran baru</p>
            </div>

            <!-- Form Body -->
            <div class="form-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('pembayaran/store') ?>" method="POST" enctype="multipart/form-data" id="pembayaranForm">
                    <?= csrf_field() ?>

                    <!-- Informasi Invoice -->
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-file-invoice"></i> Informasi Invoice
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="id_invoice" class="form-label required-field">Pilih Invoice</label>
                                <select class="form-select" id="id_invoice" name="id_invoice" required onchange="loadInvoiceData()">
                                    <option value="">Pilih Invoice...</option>
                                    <?php foreach ($invoices as $invoice): ?>
                                        <option value="<?= $invoice['id_invoice'] ?>"
                                            data-nomor="<?= $invoice['nomor_invoice'] ?>"
                                            data-total="<?= $invoice['total_harga'] ?>"
                                            data-karyawan="<?= $invoice['nama_perusahaan'] ?>">
                                            <?= $invoice['nomor_invoice'] ?> - <?= $invoice['nama_perusahaan'] ?> (<?= esc($invoice['total_harga']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div id="invoiceDetails" class="invoice-info" style="display: none;">
                                <div class="info-item">
                                    <span class="info-label">Nomor Invoice:</span>
                                    <span class="info-value" id="detailNomorInvoice">-</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Perusahaan:</span>
                                    <span class="info-value" id="detailPerusahaan">-</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total Tagihan:</span>
                                    <span class="info-value fw-bold text-primary" id="detailTotal">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pembayaran -->
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-money-bill-wave"></i> Informasi Pembayaran
                        </div>
                        <div class="card-body">
                            <div class="form-grid">
                                <div class="mb-3">
                                    <label for="nomor_invoice" class="form-label required-field">Nomor Invoice</label>
                                    <input type="text" class="form-control" id="nomor_invoice" name="nomor_invoice" readonly required>
                                    <div class="form-text">Otomatis terisi berdasarkan pilihan invoice</div>
                                </div>

                                <div class="mb-3">
                                    <label for="metode_pembayaran" class="form-label required-field">Metode Pembayaran</label>
                                    <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required onchange="toggleBankField()">
                                        <option value="">Pilih Metode...</option>
                                        <option value="transfer">Transfer Bank</option>
                                        <option value="virtual_account">Virtual Account</option>
                                        <option value="credit_card">Credit Card</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="bankField" style="display: none;">
                                    <label for="bank_tujuan" class="form-label">Bank Tujuan</label>
                                    <select class="form-select" id="bank_tujuan" name="bank_tujuan">
                                        <option value="">Pilih Bank...</option>
                                        <option value="BCA">BCA</option>
                                        <option value="Mandiri">Mandiri</option>
                                        <option value="BNI">BNI</option>
                                        <option value="BRI">BRI</option>
                                        <option value="Other">Lainnya</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="nominal_bayar" class="form-label required-field">Nominal Bayar</label>
                                    <input type="number" class="form-control" id="nominal_bayar" name="nominal_bayar" required min="0" step="0.01" oninput="formatCurrencyInput(this)">
                                    <div class="form-text">Masukkan nominal pembayaran</div>
                                </div>

                                <div class="mb-3">
                                    <label for="tanggal_bayar" class="form-label required-field">Tanggal Bayar</label>
                                    <input type="date" class="form-control" id="tanggal_bayar" name="tanggal_bayar" required value="<?= date('Y-m-d') ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="tanggal_konfirmasi" class="form-label">Tanggal Konfirmasi</label>
                                    <input type="date" class="form-control" id="tanggal_konfirmasi" name="tanggal_konfirmasi">
                                    <div class="form-text">Kosongkan jika belum dikonfirmasi</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status dan Bukti -->
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-cog"></i> Status & Bukti Pembayaran
                        </div>
                        <div class="card-body">
                            <div class="form-grid">
                                <div class="mb-3">
                                    <label for="status_pembayaran" class="form-label required-field">Status Pembayaran</label>
                                    <select class="form-select" id="status_pembayaran" name="status_pembayaran" required onchange="toggleConfirmationDate()">
                                        <option value="confirmed">Confirmed</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="catatan_admin" class="form-label">Catatan Admin</label>
                                    <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="3" placeholder="Masukkan catatan jika diperlukan..."></textarea>
                                </div>
                            </div>

                            <!-- Upload Bukti Bayar -->
                            <div class="mb-3">
                                <label class="form-label">Bukti Pembayaran</label>
                                <div class="file-upload" id="fileUploadArea">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <p class="mb-2">Klik atau drag file ke sini untuk upload</p>
                                    <p class="text-muted small">Format: JPG, PNG, PDF (Maks. 2MB)</p>
                                    <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" style="display: none;" onchange="previewFile()">
                                </div>
                                <div class="file-preview" id="filePreview"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="<?= base_url('pembayaran') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <div>
                            <button type="reset" class="btn btn-outline-danger me-2">
                                <i class="fas fa-redo me-2"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-save me-2"></i>Simpan Pembayaran
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Format currency input
        function formatCurrencyInput(input) {
            // Remove non-numeric characters
            let value = input.value.replace(/[^\d]/g, '');

            // Format with thousand separators
            if (value) {
                value = parseInt(value).toLocaleString('id-ID');
                input.value = value;
            }
        }

        // Load invoice data when selected
        function loadInvoiceData() {
            const select = document.getElementById('id_invoice');
            const selectedOption = select.options[select.selectedIndex];
            const detailsDiv = document.getElementById('invoiceDetails');
            const nomorInput = document.getElementById('nomor_invoice');

            if (selectedOption.value) {
                // Show details
                detailsDiv.style.display = 'block';
                document.getElementById('detailNomorInvoice').textContent = selectedOption.getAttribute('data-nomor');
                document.getElementById('detailPerusahaan').textContent = selectedOption.getAttribute('data-karyawan');
                document.getElementById('detailTotal').textContent = 'Rp ' + parseInt(selectedOption.getAttribute('data-total')).toLocaleString('id-ID');

                // Auto-fill nomor_invoice field
                nomorInput.value = selectedOption.getAttribute('data-nomor');

                // Auto-fill nominal_bayar with total amount
                document.getElementById('nominal_bayar').value = selectedOption.getAttribute('data-total');
            } else {
                detailsDiv.style.display = 'none';
                nomorInput.value = '';
                document.getElementById('nominal_bayar').value = '';
            }
        }

        // Toggle bank field based on payment method
        function toggleBankField() {
            const method = document.getElementById('metode_pembayaran').value;
            const bankField = document.getElementById('bankField');

            if (method === 'transfer') {
                bankField.style.display = 'block';
                document.getElementById('bank_tujuan').setAttribute('required', 'required');
            } else {
                bankField.style.display = 'none';
                document.getElementById('bank_tujuan').removeAttribute('required');
            }
        }

        // Toggle confirmation date based on status
        function toggleConfirmationDate() {
            const status = document.getElementById('status_pembayaran').value;
            const confirmDate = document.getElementById('tanggal_konfirmasi');

            if (status === 'confirmed') {
                confirmDate.value = '<?= date('Y-m-d') ?>';
            } else if (status === 'pending') {
                confirmDate.value = '';
            }
        }

        // File upload handling
        document.getElementById('fileUploadArea').addEventListener('click', function() {
            document.getElementById('bukti_bayar').click();
        });

        // Drag and drop functionality
        const fileUploadArea = document.getElementById('fileUploadArea');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            fileUploadArea.classList.add('dragover');
        }

        function unhighlight() {
            fileUploadArea.classList.remove('dragover');
        }

        fileUploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            document.getElementById('bukti_bayar').files = files;
            previewFile();
        }

        // File preview
        function previewFile() {
            const file = document.getElementById('bukti_bayar').files[0];
            const preview = document.getElementById('filePreview');

            if (file) {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="img-thumbnail">`;
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    preview.innerHTML = `
                        <div class="alert alert-info">
                            <i class="fas fa-file-pdf fa-2x text-danger mb-2"></i>
                            <p class="mb-0">File PDF: ${file.name}</p>
                        </div>
                    `;
                } else {
                    preview.innerHTML = `
                        <div class="alert alert-warning">
                            <i class="fas fa-file fa-2x text-warning mb-2"></i>
                            <p class="mb-0">File: ${file.name}</p>
                        </div>
                    `;
                }
            } else {
                preview.innerHTML = '';
            }
        }

        // Form validation
        document.getElementById('pembayaranForm').addEventListener('submit', function(e) {
            const nominal = document.getElementById('nominal_bayar').value;
            const file = document.getElementById('bukti_bayar').files[0];

            // Validate nominal
            if (!nominal || parseFloat(nominal) <= 0) {
                e.preventDefault();
                alert('Nominal pembayaran harus diisi dengan nilai yang valid');
                return;
            }

            // Validate file size (2MB max)
            if (file && file.size > 2 * 1024 * 1024) {
                e.preventDefault();
                alert('Ukuran file maksimal 2MB');
                return;
            }
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            toggleBankField();
            toggleConfirmationDate();
        });
    </script>
</body>

</html>