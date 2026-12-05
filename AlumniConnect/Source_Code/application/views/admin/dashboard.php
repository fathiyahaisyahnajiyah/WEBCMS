<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - AlumniConnect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body class="ac-dashboard">

<div class="ac-wrapper">

    <!-- SIDEBAR -->
    <aside class="ac-sidebar">

        <div class="ac-brand">
            <div class="ac-brand-icon">
                <i class="fw-bold">AC</i>
            </div>

            <div>
                <h5>AlumniConnect</h5>
                <small>Buku Kontak Alumni</small>
            </div>
        </div>

        <div class="ac-menu">

            <p class="ac-menu-title">MENU UTAMA</p>

            <a href="<?= site_url('dashboard'); ?>" class="ac-menu-link active">
                <span>▦</span>
                Dashboard
            </a>

            <p class="ac-menu-title">DATA ALUMNI</p>

            <a href="<?= site_url('alumni'); ?>" class="ac-menu-link">
                <span>♙</span>
                Data Alumni
            </a>

            <a href="<?= site_url('alumni/tambah'); ?>" class="ac-menu-link">
                <span>＋</span>
                Tambah Alumni
            </a>

            <p class="ac-menu-title">AKUN</p>

            
            <a href="<?= site_url('auth/logout'); ?>"
            class="ac-menu-link"
            onclick="return confirm('Yakin ingin keluar dari situs web ini?');">
                <span class="ac-menu-icon">→</span>
                Logout
            </a>


        </div>

        <div class="ac-sidebar-footer">
            Sistem Informasi Alumni
        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="ac-main">

        <!-- HEADER -->
        <div class="ac-header">

            <div>
                <h2>Dashboard</h2>
                <p>Ringkasan informasi data alumni</p>
            </div>

            <div class="ac-admin-info">
                Administrator:
                <strong>
                    <?= html_escape($this->session->userdata('username')); ?>
                </strong>
            </div>

        </div>


        <!-- SAMBUTAN -->
        <div class="ac-welcome">

            <h3>Selamat Datang di AlumniConnect!</h3>

            <p>
                Kelola dan temukan kembali data alumni dengan lebih mudah,
                terstruktur, dan efisien.
            </p>

        </div>


        <!-- RINGKASAN -->
        <h4 class="ac-section-title">Ringkasan Data Alumni</h4>

        <div class="row g-4">

            <!-- TOTAL ALUMNI -->
            <div class="col-md-6 col-xl-4">

                <div class="ac-stat-card">

                    <div class="ac-stat-icon">♙</div>

                    <p>Total Alumni</p>

                    <h2><?= $total_alumni; ?></h2>

                    <a href="<?= site_url('alumni'); ?>">
                        Lihat Data Alumni →
                    </a>

                </div>

            </div>


            <!-- TAMBAH ALUMNI -->
            <div class="col-md-6 col-xl-4">

                <div class="ac-stat-card">

                    <div class="ac-stat-icon">＋</div>

                    <p>Pengelolaan Data</p>

                    <h5>Tambah Alumni</h5>

                    <span>Tambahkan informasi alumni baru.</span>

                    <a href="<?= site_url('alumni/tambah'); ?>">
                        Tambah Data →
                    </a>

                </div>

            </div>

        </div>


        <!-- DAFTAR ALUMNI TERBARU -->
        <div class="ac-content-card">

            <div class="ac-card-header">

                <div>
                    <h5>Daftar Alumni Terbaru</h5>
                    <p>Data alumni yang terakhir ditambahkan</p>
                </div>

                <a href="<?= site_url('alumni'); ?>" class="btn ac-btn-primary">
                    Lihat Semua
                </a>

            </div>


            <div class="table-responsive">

                <table class="table ac-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alumni</th>
                            <th>NIM</th>
                            <th>Tahun Lulus</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($alumni)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($alumni as $row): ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= html_escape($row->nama); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->nim); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->tahun_lulus); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->email); ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada data alumni.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="ac-footer">
            © <?= date('Y'); ?> AlumniConnect. Buku Kontak Alumni.
        </div>

    </main>

</div>

</body>
</html>
