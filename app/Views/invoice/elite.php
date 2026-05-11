<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= esc($invoice['nomor_invoice']) ?> - SNOBA HRIS</title>

    <link rel="stylesheet" href="<?= base_url('public/assets/css/invoice.css') ?>">

</head>

<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1>INVOICE</h1>
            <p>SNOBA HRIS - Paket Berlangganan</p>
            <div class="invoice-date">Tanggal: <span id="invoice-date"><?= esc($invoice['tanggal_invoice'] ?? date('d F Y')) ?></span></div>
        </div>

        <div class="invoice-body">
            <div class="invoice-id">
                No. Invoice: <span><?= esc($invoice['nomor_invoice']) ?></span>
            </div>

            <div class="info-grid">
                <div class="company-info">
                    <div class="info-section">
                        <h2>Dari:</h2>
                        <div class="info-item">
                            <span class="info-label">Perusahaan:</span>
                            <span>PT SNOBA Teknologi Indonesia</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Alamat:</span>
                            <span>Jl. Teknologi No. 123, Jakarta Selatan</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Telepon:</span>
                            <span>(021) 4567-8901</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span>info@snobahris.co.id</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Website:</span>
                            <span>www.snobahris.co.id</span>
                        </div>
                    </div>
                </div>

                <div class="client-info">
                    <div class="info-section">
                        <h2>Kepada:</h2>
                        <div class="info-item">
                            <span class="info-label">Perusahaan:</span>
                            <span id="client-company"><?= esc($invoice['nama_perusahaan'] ?? '[Nama Perusahaan]') ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">ID Karyawan:</span>
                            <span id="client-id"><?= esc($invoice['id_karyawan'] ?? '[ID Karyawan]') ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Alamat:</span>
                            <span id="client-address"><?= esc($invoice['alamat_perusahaan'] ?? '[Alamat Perusahaan]') ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Telepon:</span>
                            <span id="client-phone"><?= esc($invoice['telepon_perusahaan'] ?? '[Nomor Telepon]') ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span id="client-email"><?= esc($invoice['email_perusahaan'] ?? '[Email Perusahaan]') ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Periode Layanan -->
            <div class="service-period">
                <h3>Periode Berlangganan</h3>
                <div class="period-dates">
                    <div class="period-item">
                        <span class="period-label">Tanggal Mulai</span>
                        <span class="period-value" id="start-date"><?= esc($invoice['tanggal_mulai'] ?? '[Tanggal Mulai]') ?></span>
                    </div>
                    <div class="period-item">
                        <span class="period-label">Tanggal Berakhir</span>
                        <span class="period-value" id="end-date"><?= esc($invoice['tanggal_berakhir'] ?? '[Tanggal Berakhir]') ?></span>
                    </div>
                    <div class="period-item">
                        <span class="period-label">Durasi</span>
                        <span class="period-value" id="duration"><?= esc($invoice['periode_langganan'] ?? '[Periode]') ?> Bulan</span>
                    </div>
                </div>
            </div>

            <!-- Detail Layanan -->
            <div class="invoice-details">
                <div class="package-info">
                    <div class="package-name"><?= esc($invoice['tipe_paket'] ?? 'Paket Elite') ?></div>
                    <p class="package-description"><?= esc($invoice['deskripsi_paket'] ?? 'Cocok untuk UKM yang memulai digitalisasi HR') ?></p>
                </div>

                <table class="service-table">
                    <thead>
                        <tr>
                            <th>Deskripsi Layanan</th>
                            <th>Periode</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong><?= esc($invoice['tipe_paket'] ?? 'Paket Pro') ?></strong><br>
                                <small><?= esc($invoice['deskripsi_paket'] ?? 'Layanan HRIS Lengkap') ?></small>
                            </td>
                            <td class="text-center"><?= esc($invoice['periode_langganan'] ?? '1') ?> Bulan</td>

                            <td class="text-right">Rp <?= number_format($invoice['harga_per_bulan'] ?? 0, 0, ',', '.') ?></td>

                            <td class="text-center">1</td>

                            <td class="text-right">Rp <?= number_format($invoice['subtotal'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>

                <div class="features-list">
                    <h3>Fitur yang termasuk:</h3>
                    <ul class="features">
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

            <!-- Rincian Biaya -->
             <div class="invoice-summary">
                <div class="summary-item">
                    <div class="summary-label">Subtotal:</div>
                    <div class="summary-value">Rp <?= number_format($invoice['subtotal'] ?? 0, 0, ',', '.') ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Diskon (<?= esc($invoice['discount_percentage'] ?? '0') ?>%):</div>
                    <div class="summary-value discount-item">- Rp <?= number_format($invoice['discount_amount'] ?? 0, 0, ',', '.') ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Subtotal setelah diskon:</div>
                    <div class="summary-value">Rp <?= number_format($invoice['subtotal_setelah_diskon'] ?? 0, 0, ',', '.') ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Pajak (<?= esc($invoice['pajak_percentage'] ?? '0') ?>%):</div>
                    <div class="summary-value">+ Rp <?= number_format($invoice['pajak_amount'] ?? 0, 0, ',', '.') ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Total:</div>
                    <div class="summary-value">Rp <?= number_format($invoice['total_harga'] ?? 0, 0, ',', '.') ?></div>
                </div>
            </div>

            <!-- Informasi Pembayaran -->
            <div class="payment-info">
                <h3>Informasi Pembayaran</h3>
                <p>Pembayaran dapat dilakukan melalui transfer bank ke rekening berikut:</p>
                <div style="margin: 15px 0;">
                    <p><strong>Bank BCA:</strong> 123-456-7890 (PT SNOBA Teknologi Indonesia)</p>
                    <p><strong>Bank Mandiri:</strong> 098-765-4321 (PT SNOBA Teknologi Indonesia)</p>
                </div>
                <div style="margin: 15px 0;">
                    <p><strong>Virtual Account:</strong></p>
                    <p>• BCA: 1234567890123456</p>
                    <p>• Mandiri: 0987654321098765</p>
                </div>
                <p><strong>Harap sertakan kode invoice <span style="color: #e65100;"><?= esc($invoice['nomor_invoice']) ?></span> pada berita transfer.</strong></p>
            </div>

            <!-- Termin dan Ketentuan -->
            <div class="terms-conditions">
                <h3>Termin dan Ketentuan:</h3>
                <ul>
                    <li>Pembayaran jatuh tempo: <strong><?= esc($invoice['tanggal_jatuh_tempo'] ?? '7 hari setelah invoice diterima') ?></strong></li>
                    <li>Pembayaran setelah jatuh tempo dikenakan denda 2% per bulan</li>
                    <li>Layanan aktif setelah pembayaran diterima dan dikonfirmasi</li>
                    <li>Tidak ada pengembalian dana setelah layanan aktif</li>
                    <li>Masa tenggang: 3 hari setelah jatuh tempo</li>
                </ul>
            </div>
        </div>

        <div class="invoice-footer">
            <p>Terima kasih telah memilih SNOBA HRIS. Invoice ini valid hingga: <strong><?= esc($invoice['tanggal_jatuh_tempo'] ?? '30 November 2023') ?></strong></p>
            <p>Untuk pertanyaan dan bantuan, hubungi: support@snobahris.co.id | (021) 4567-8901</p>
            <div class="action-buttons">
                <a href="<?= base_url('admin/index') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak Invoice
                </button>
                <button class="btn btn-secondary" onclick="downloadPDF()">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </div>
        </div>
    </div>

    <script>
        // Format tanggal
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            const options = {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            };
            return date.toLocaleDateString('id-ID', options);
        }

        // Initialize data
        document.addEventListener('DOMContentLoaded', function() {
            // Format dates
            const invoiceDate = document.getElementById('invoice-date');
            const startDate = document.getElementById('start-date');
            const endDate = document.getElementById('end-date');

            if (invoiceDate.textContent.includes('[')) {
                invoiceDate.textContent = formatDate(new Date());
            }
            if (startDate.textContent.includes('[')) {
                startDate.textContent = formatDate(new Date());
            }
            if (endDate.textContent.includes('[')) {
                const end = new Date();
                end.setMonth(end.getMonth() + 1);
                endDate.textContent = formatDate(end);
            }

        });

        // Download PDF function (placeholder)
        function downloadPDF() {
            alert('Fitur download PDF akan segera tersedia!');
            // Implement PDF generation here
            // window.print() can be used as alternative
        }

        // Print optimization
        window.onbeforeprint = function() {
            document.querySelector('.action-buttons').style.display = 'none';
        };

        window.onafterprint = function() {
            document.querySelector('.action-buttons').style.display = 'flex';
        };
    </script>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>

</html>