<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Berlangganan - SNOBA HRIS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            transition: margin-left 0.3s ease;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            position: fixed;
            left: 0;
            top: 0;
            transition: transform 0.3s ease;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #34495e;
            background: rgba(0, 0, 0, 0.2);
        }

        .sidebar-header h3 {
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .user-info .dropdown-toggle {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0;
        }

        .menu-item {
            padding: 15px 25px;
            color: #ecf0f1;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: #667eea;
            color: white;
        }

        .menu-item.active {
            background: rgba(102, 126, 234, 0.2);
            border-left-color: #667eea;
            color: white;
        }

        .menu-item i {
            margin-right: 15px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Top Navigation */
        .top-nav {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px 30px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            gap: 20px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .active-package {
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(255, 152, 0, 0.3);
            animation: pulse 2s infinite;
            position: relative;
            overflow: hidden;
        }

        .active-package::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }

        .active-package.pro {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            box-shadow: 0 4px 10px rgba(33, 150, 243, 0.3);
        }

        .active-package.elite {
            background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
            box-shadow: 0 4px 10px rgba(255, 152, 0, 0.3);
        }

        .package-icon {
            font-size: 1.2rem;
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #667eea;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .menu-toggle:hover {
            background: rgba(102, 126, 234, 0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* Content Area */
        .content-wrapper {
            flex: 1;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .pricing-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
            max-width: 1200px;
            width: 100%;
        }

        .pricing-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            flex: 1;
            min-width: 300px;
            max-width: 350px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .pricing-card.popular {
            border: 3px solid #667eea;
            transform: scale(1.05);
        }

        .pricing-card.popular:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .pricing-card.active {
            border: 3px solid #4CAF50;
            box-shadow: 0 0 20px rgba(76, 175, 80, 0.5);
        }

        .pricing-card.active::after {
            content: 'AKTIF';
            position: absolute;
            top: 20px;
            left: -30px;
            background: #4CAF50;
            color: white;
            padding: 8px 40px;
            transform: rotate(-45deg);
            font-size: 0.8rem;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .popular-badge {
            position: absolute;
            top: 20px;
            right: -30px;
            background: #667eea;
            color: white;
            padding: 8px 40px;
            transform: rotate(45deg);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .package-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .package-description {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .price {
            margin-bottom: 30px;
        }

        .price-amount {
            font-size: 3rem;
            font-weight: 700;
            color: #667eea;
            line-height: 1;
        }

        .price-period {
            color: #666;
            font-size: 0.9rem;
        }

        .features {
            list-style: none;
            margin-bottom: 35px;
            text-align: left;
        }

        .features li {
            padding: 8px 0;
            color: #555;
            display: flex;
            align-items: center;
        }

        .features li::before {
            content: "✓";
            color: #4CAF50;
            font-weight: bold;
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .cta-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .cta-button.secondary {
            background: #f8f9fa;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .cta-button.secondary:hover {
            background: #667eea;
            color: white;
        }

        .cta-button.active {
            background: #4CAF50;
            cursor: default;
        }

        .cta-button.active:hover {
            transform: none;
            box-shadow: none;
        }

        /* Animations */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 152, 0, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 152, 0, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 152, 0, 0);
            }
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%) rotate(45deg);
            }
            100% {
                transform: translateX(100%) rotate(45deg);
            }
        }

        /* Overlay untuk mobile */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
        }

        .overlay.active {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }

            .pricing-container {
                flex-direction: column;
            }

            .pricing-card.popular {
                transform: scale(1);
            }

            .pricing-card.popular:hover {
                transform: translateY(-10px);
            }

            .header h1 {
                font-size: 2rem;
            }

            .top-nav {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }

            .nav-right {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (min-width: 769px) {
            .overlay {
                display: none !important;
            }
        }
    </style>
    <!-- Font Awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">

        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="nav-right">
                <!-- Indikator Paket Aktif di sebelah kiri profil user -->
                <div class="active-package elite" id="activePackage">
                    <i class="package-icon fas fa-crown"></i>
                    <span>Paket Elite Aktif</span>
                </div>

                <div class="user-info">
                    <div class="dropdown user-info">
                        <button class="dropdown-toggle p-0" type="button" id="userDropdownMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar">A</div>
                            <span>Profil User</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdownMenu">
                            <li><a class="dropdown-item" href="#">Profil</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('riwayat_invoice') ?>">Invoice</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="<?= base_url('page/login') ?>">Keluar</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <div class="header">
                <h1>Pilih Paket Berlangganan</h1>
                <p>Pilih paket yang sesuai dengan kebutuhan bisnis Anda</p>
            </div>

            <div class="pricing-container">
                <!-- Paket Dasar -->
                <div class="pricing-card">
                    <div class="package-name">Pro</div>
                    <p class="package-description">Cocok untuk UKM yang memulai digitalisasi HR</p>

                    <div class="price">
                        <div class="price-amount">Rp 4.999.000</div>
                        <div class="price-period">per bulan</div>
                    </div>

                    <ul class="features">
                        <li>Absensi Android & ios</li>
                        <li>Absensi lokasi GPS</li>
                        <li>Manajemen Karyawan</li>
                        <li>Cuti & izin</li>
                        <li>Payroll</li>
                        <li>Jadwal & Shift kerja</li>
                        <li>Lembur & THR</li>
                    </ul>

                    <button class="cta-button secondary">Pilih Paket</button>
                </div>

                <!-- Paket Profesional -->
                <div class="pricing-card popular active">
                    <div class="popular-badge">POPULAR</div>
                    <div class="package-name">Elite</div>
                    <p class="package-description">Solusi lengkap untuk perusahaan berkembang</p>

                    <div class="price">
                        <div class="price-amount">Rp 7.999.000</div>
                        <div class="price-period">per bulan</div>
                    </div>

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

                    <button class="cta-button active">Paket Aktif</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animasi untuk tombol paket
        document.querySelectorAll('.cta-button').forEach(button => {
            button.addEventListener('click', function(e) {
                // Animasi klik
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Animasi scroll halus
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Simulasi perubahan paket (untuk demo)
        document.addEventListener('DOMContentLoaded', function() {
            // Ganti paket aktif setiap 5 detik untuk demo
            setInterval(function() {
                const activePackage = document.getElementById('activePackage');
                const proCard = document.querySelector('.pricing-card:not(.popular)');
                const eliteCard = document.querySelector('.pricing-card.popular');
                
                if (activePackage.classList.contains('elite')) {
                    // Ganti ke paket Pro
                    activePackage.classList.remove('elite');
                    activePackage.classList.add('pro');
                    activePackage.innerHTML = '<i class="package-icon fas fa-star"></i><span>Paket Pro Aktif</span>';
                    
                    eliteCard.classList.remove('active');
                    eliteCard.querySelector('.cta-button').textContent = 'Pilih Paket';
                    eliteCard.querySelector('.cta-button').classList.remove('active');
                    eliteCard.querySelector('.cta-button').classList.add('secondary');
                    
                    proCard.classList.add('active');
                    proCard.querySelector('.cta-button').textContent = 'Paket Aktif';
                    proCard.querySelector('.cta-button').classList.remove('secondary');
                    proCard.querySelector('.cta-button').classList.add('active');
                } else {
                    // Ganti ke paket Elite
                    activePackage.classList.remove('pro');
                    activePackage.classList.add('elite');
                    activePackage.innerHTML = '<i class="package-icon fas fa-crown"></i><span>Paket Elite Aktif</span>';
                    
                    proCard.classList.remove('active');
                    proCard.querySelector('.cta-button').textContent = 'Pilih Paket';
                    proCard.querySelector('.cta-button').classList.remove('active');
                    proCard.querySelector('.cta-button').classList.add('secondary');
                    
                    eliteCard.classList.add('active');
                    eliteCard.querySelector('.cta-button').textContent = 'Paket Aktif';
                    eliteCard.querySelector('.cta-button').classList.remove('secondary');
                    eliteCard.querySelector('.cta-button').classList.add('active');
                }
            }, 5000);
        });

        // Responsive behavior
        function handleResize() {
            if (window.innerWidth > 768) {
                if (sidebar) sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
                if (overlay) overlay.classList.remove('active');
            } else {
                if (sidebar) sidebar.classList.add('collapsed');
                mainContent.classList.remove('expanded');
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize(); // Initialize on load
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>