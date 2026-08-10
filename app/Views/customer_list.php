<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?? 'Daftar Pelanggan' ?></title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #eef2f7;
            font-family: 'Poppins', sans-serif;
            color: #2d3436;
        }

        .main-container {
            padding-top: 50px;
            padding-bottom: 50px;
        }

        .card-custom {
            background: #fff;
            border: none;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        }

        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .header-title {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .header-subtitle {
            color: #64748b;
            margin-top: 5px;
            font-size: 14px;
        }

        .top-badge {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .table-responsive {
            border-radius: 18px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8fafc;
            border: none;
            padding: 18px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 700;
        }

        .table tbody tr {
            transition: 0.3s;
        }

        .table tbody tr:hover {
            background: #f8fbff;
            transform: scale(1.002);
        }

        .table tbody td {
            padding: 18px;
            vertical-align: middle;
            border-top: 1px solid #edf2f7;
            font-size: 14px;
        }

        .company-name {
            font-weight: 600;
            color: #0f172a;
        }

        .email-text {
            color: #475569;
            font-size: 13px;
        }

        .id-badge {
            background: #eff6ff;
            color: #2563eb;
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 600;
            display: inline-block;
        }

        .ticket-badge {
            background: #ecfeff;
            color: #0891b2;
            padding: 8px 14px;
            border-radius: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-update {
            border: none;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: white;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.25);
        }

        .btn-update:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.35);
        }

        /* Alert */
        .alert {
            border: none;
            border-radius: 14px;
            padding: 15px 20px;
            font-size: 14px;
        }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 22px;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            padding: 20px 25px;
        }

        .modal-title {
            font-weight: 600;
        }

        .modal-body {
            padding: 30px;
        }

        .modal-footer {
            border: none;
            padding: 20px 30px;
            background: #f8fafc;
        }

        .form-group label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid #dbe2ea;
            padding: 12px 15px;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 12px;
            padding: 10px 22px;
            font-weight: 600;
        }

        .btn-light {
            border-radius: 12px;
            padding: 10px 22px;
            font-weight: 500;
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 50px;
            margin-bottom: 15px;
        }

        @media(max-width:768px) {

            .header-wrapper {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .table thead {
                display: none;
            }

            .table tbody tr {
                display: block;
                margin-bottom: 15px;
                border-radius: 16px;
                background: white;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }

            .table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 16px;
            }

            .table tbody td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #64748b;
            }
        }
    </style>
</head>

<body>

    <div class="container main-container">

        <div class="card-custom">

            <div class="header-wrapper">
                <div>
                    <h2 class="header-title">
                        <i class="fas fa-users mr-2 text-primary"></i>
                        <?= $judul ?? 'Daftar Pelanggan' ?>
                    </h2>

                    <div class="header-subtitle">
                        Kelola data pelanggan dan fitur analisis customer churn
                    </div>
                </div>

                <div class="d-flex align-items-center flex-wrap gap-2">

                    <button type="button" class="btn btn-primary btn-md me-2" data-toggle="modal" data-target="#modalTambahCustomer">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Customer
                    </button>

                    <span class="text-muted me-2">|</span>

                    <a href="<?= site_url('admin/index') ?>" class="btn btn-primary btn-md me-2">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>

                    <span class="text-muted me-2">|</span>

                    <div class="top-badge">
                        <i class="fas fa-chart-line mr-2"></i>
                        Total: <?= count($list_karyawan ?? []) ?> Pelanggan
                    </div>
                </div>

                <!-- Alert -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= session()->getFlashdata('success') ?>

                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Perusahaan</th>
                                <th>PIC</th>
                                <th>Email</th>
                                <th class="text-center">Support Ticket</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($list_karyawan)) : ?>

                                <?php foreach ($list_karyawan as $row) : ?>

                                    <tr>

                                        <td data-label="ID">
                                            <span class="id-badge">
                                                #<?= $row['id_karyawan'] ?>
                                            </span>
                                        </td>

                                        <td data-label="Perusahaan">
                                            <div class="company-name">
                                                <?= $row['nama_perusahaan'] ?>
                                            </div>
                                        </td>

                                        <td data-label="PIC">
                                            <?= $row['nama_pic'] ?>
                                        </td>

                                        <td data-label="Email">
                                            <span class="email-text">
                                                <?= $row['email_perusahaan'] ?>
                                            </span>
                                        </td>

                                        <td class="text-center" data-label="Support">
                                            <span class="ticket-badge">
                                                <i class="fas fa-ticket-alt"></i>
                                                <?= $row['support_tickets'] ?? 0 ?>
                                            </span>
                                        </td>

                                        <td class="text-center" data-label="Aksi">

                                            <button
                                                type="button"
                                                class="btn btn-update"
                                                data-toggle="modal"
                                                data-target="#modalEdit<?= $row['id_karyawan'] ?>">
                                                <i class="fas fa-edit mr-1"></i>
                                                Update
                                            </button>

                                        </td>

                                    </tr>

                                    <!-- Modal -->
                                    <div class="modal fade"
                                        id="modalEdit<?= $row['id_karyawan'] ?>"
                                        tabindex="-1">

                                        <div class="modal-dialog modal-dialog-centered">

                                            <div class="modal-content">

                                                <form action="<?= base_url('home/update_features') ?>" method="post">

                                                    <?= csrf_field() ?>

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            <i class="fas fa-sliders-h mr-2"></i>
                                                            Input Data Analisis
                                                        </h5>

                                                        <button type="button"
                                                            class="close text-white"
                                                            data-dismiss="modal">
                                                            <span>&times;</span>
                                                        </button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <input type="hidden"
                                                            name="id_karyawan"
                                                            value="<?= $row['id_karyawan'] ?>">

                                                        <div class="form-group">
                                                            <label>Support Tickets</label>

                                                            <input type="number"
                                                                min="0"
                                                                name="support_tickets"
                                                                class="form-control"
                                                                value="<?= $row['support_tickets'] ?? 0 ?>"
                                                                required>

                                                            <small class="text-muted">
                                                                Jumlah komplain pelanggan
                                                            </small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Avg Weekly Usage (Hours)</label>

                                                            <input type="number"
                                                                min="0"
                                                                step="0.1"
                                                                name="avg_weekly_usage_hours"
                                                                class="form-control"
                                                                value="<?= $row['avg_weekly_usage_hours'] ?? 0 ?>"
                                                                required>

                                                            <small class="text-muted">
                                                                Rata-rata penggunaan sistem per minggu
                                                            </small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Last Login (Days Ago)</label>

                                                            <input type="number"
                                                                min="0"
                                                                name="last_login_days_ago"
                                                                class="form-control"
                                                                value="<?= $row['last_login_days_ago'] ?? 0 ?>"
                                                                required>

                                                            <small class="text-muted">
                                                                Hari sejak login terakhir
                                                            </small>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="button"
                                                            class="btn btn-light"
                                                            data-dismiss="modal">
                                                            Batal
                                                        </button>

                                                        <button type="submit"
                                                            class="btn btn-primary">
                                                            <i class="fas fa-save mr-1"></i>
                                                            Simpan
                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            <?php else : ?>

                                <tr>
                                    <td colspan="6">

                                        <div class="empty-state">
                                            <i class="fas fa-database"></i>
                                            <h5>Belum Ada Data Pelanggan</h5>
                                            <p>Data customer akan tampil di halaman ini.</p>
                                        </div>

                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="modal fade" id="modalTambahCustomer" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">

                    <form action="<?= base_url('home/tambah_customer') ?>" method="post" id="formTambahCustomer">

                        <?= csrf_field() ?>

                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-user-plus mr-2"></i>
                                Tambah Customer Baru
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nama Perusahaan <span class="required">*</span></label>
                                        <input type="text"
                                            name="nama_perusahaan"
                                            class="form-control"
                                            placeholder="Masukkan nama perusahaan"
                                            required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nama PIC <span class="required">*</span></label>
                                        <input type="text"
                                            name="nama_pic"
                                            class="form-control"
                                            placeholder="Masukkan nama PIC"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jabatan PIC <span class="required">*</span></label>
                                        <input type="text"
                                            name="jabatan_pic"
                                            class="form-control"
                                            placeholder="Contoh: Manager, Direktur, dll"
                                            required>
                                        <small class="text-muted">Jabatan dari PIC yang bertanggung jawab</small>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email Perusahaan <span class="required">*</span></label>
                                            <input type="email"
                                                name="email_perusahaan"
                                                class="form-control"
                                                placeholder="Masukkan email perusahaan"
                                                required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nomor Telepon</label>
                                            <input type="text"
                                                name="telepon_perusahaan"
                                                class="form-control"
                                                placeholder="Masukkan nomor telepon">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat_perusahaan"
                                        class="form-control"
                                        rows="2"
                                        placeholder="Masukkan alamat perusahaan"></textarea>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-dismiss="modal">
                                    <i class="fas fa-times mr-1"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-primary" id="btnSimpanCustomer">
                                    <i class="fas fa-save mr-1"></i> Simpan Customer
                                </button>
                            </div>

                    </form>

                </div>
            </div>
        </div>

        <!-- JS -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>