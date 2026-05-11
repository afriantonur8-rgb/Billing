<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Riwayat Pembayaran</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        header {
            background: linear-gradient(135deg, #4f6df5, #3a56d8);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        header p {
            opacity: 0.9;
        }
        
        .invoice-history {
            padding: 30px;
        }
        
        .section-title {
            font-size: 20px;
            margin-bottom: 20px;
            color: #3a56d8;
            border-bottom: 2px solid #f0f2f5;
            padding-bottom: 10px;
        }
        
        .invoice-item {
            background-color: #f9fafc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #4f6df5;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .invoice-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .invoice-name {
            font-weight: 600;
            font-size: 18px;
        }
        
        .invoice-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-paid {
            background-color: #e6f7ee;
            color: #0c9d61;
        }
        
        .status-pending {
            background-color: #fff4e5;
            color: #ff9800;
        }
        
        .invoice-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px dashed #eaeaea;
        }
        
        .detail-label {
            color: #666;
        }
        
        .detail-value {
            font-weight: 500;
        }
        
        .no-invoices {
            text-align: center;
            padding: 40px 20px;
            color: #888;
        }
        
        .no-invoices p {
            margin-bottom: 15px;
        }
        
        .action-buttons {
            display: flex;
            justify-content: space-between;
            padding: 20px 30px;
            background-color: #f0f2f5;
            border-top: 1px solid #e0e0e0;
        }
        
        .btn {
            padding: 14px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            margin: 0 8px;
        }
        
        .btn-primary {
            background-color: #4f6df5;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #3a56d8;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(79, 109, 245, 0.3);
        }
        
        .btn-secondary {
            background-color: #f0f2f5;
            color: #4f6df5;
            border: 1px solid #d0d5dd;
        }
        
        .btn-secondary:hover {
            background-color: #e4e7ec;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background-color: #0c9d61;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #0a8a54;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(12, 157, 97, 0.3);
        }
        
        @media (max-width: 600px) {
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                margin: 8px 0;
            }
            
            .invoice-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Riwayat Invoice</h1>
            <p>Lihat dan kelola riwayat pembayaran Anda</p>
        </header>
        
        <div class="invoice-history">
            <h2 class="section-title">Invoice Terbaru</h2>
            
            <div class="invoice-item">
                <div class="invoice-header">
                    <div class="invoice-name">Paket Premium - 6 Bulan</div>
                    <div class="invoice-status status-paid">Lunas</div>
                </div>
                <p>Berlaku hingga: 15 Oktober 2023</p>
                
                <div class="invoice-details">
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Pembayaran:</span>
                        <span class="detail-value">15 April 2023</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Metode Pembayaran:</span>
                        <span class="detail-value">Transfer Bank</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">No. Invoice:</span>
                        <span class="detail-value">INV-20230415-001</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total:</span>
                        <span class="detail-value">Rp 599.000</span>
                    </div>
                </div>
            </div>
            
            <div class="invoice-item">
                <div class="invoice-header">
                    <div class="invoice-name">Paket Basic - 3 Bulan</div>
                    <div class="invoice-status status-paid">Lunas</div>
                </div>
                <p>Berlaku hingga: 15 Januari 2023</p>
                
                <div class="invoice-details">
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Pembayaran:</span>
                        <span class="detail-value">15 Oktober 2022</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Metode Pembayaran:</span>
                        <span class="detail-value">Kartu Kredit</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">No. Invoice:</span>
                        <span class="detail-value">INV-20221015-002</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total:</span>
                        <span class="detail-value">Rp 299.000</span>
                    </div>
                </div>
            </div>
            
            <div class="invoice-item">
                <div class="invoice-header">
                    <div class="invoice-name">Paket Trial - 1 Bulan</div>
                    <div class="invoice-status status-paid">Lunas</div>
                </div>
                <p>Berlaku hingga: 15 Juli 2022</p>
                
                <div class="invoice-details">
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Pembayaran:</span>
                        <span class="detail-value">15 Juni 2022</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Metode Pembayaran:</span>
                        <span class="detail-value">E-Wallet</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">No. Invoice:</span>
                        <span class="detail-value">INV-20220615-003</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total:</span>
                        <span class="detail-value">Rp 99.000</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
           <a href="<?= base_url('create') ?>" class="btn btn-primary">Pilih Paket</a>
            <button class="btn btn-secondary">Perpanjang Paket</button>
        </div>
    </div>

    <script>
        // Menambahkan efek interaktif pada tombol
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function() {
                // Efek animasi klik
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
                
            });
        });
    </script>
</body>
</html>