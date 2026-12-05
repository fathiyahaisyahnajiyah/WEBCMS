<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Alumni - AlumniConnect</title>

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

            <a href="<?= site_url('dashboard'); ?>" class="ac-menu-link">
                <span>▦</span>
                Dashboard
            </a>

            <p class="ac-menu-title">DATA ALUMNI</p>

            <a href="<?= site_url('alumni'); ?>" class="ac-menu-link active">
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
                <h2>Data Alumni</h2>
                <p>Kelola informasi dan kontak alumni</p>
            </div>

            <div class="ac-admin-info">
                Administrator:
                <strong>
                    <?= html_escape($this->session->userdata('username')); ?>
                </strong>
            </div>

        </div>


        <!-- PESAN SUKSES -->
        
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong>
                <?= $this->session->flashdata('success'); ?>

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal!</strong>
                <?= $this->session->flashdata('error'); ?>

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        <?php endif; ?>



        <!-- KARTU DATA ALUMNI -->
        <div class="ac-content-card">

            <div class="ac-card-header">

                <div>
                    <h5>Daftar Alumni</h5>
                    <p>Informasi seluruh alumni yang terdaftar di sistem</p>
                </div>

                <a href="<?= site_url('alumni/tambah'); ?>"
                   class="btn ac-btn-primary">
                    + Tambah Alumni
                </a>

            </div>


            <!-- TABEL -->
            <div class="table-responsive">

                <table class="table ac-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alumni</th>
                            <th>Foto</th>
                            <th>NIM</th>
                            <th>Tahun Masuk</th>
                            <th>Tahun Lulus</th>
                            <th>Pekerjaan</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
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
                                        <?php if (!empty($row->foto)): ?>

                                            <img
                                                src="<?= base_url('assets/uploads/alumni/' . $row->foto); ?>"
                                                width="65"
                                                height="65"
                                                style="object-fit: cover; border-radius: 8px;"
                                                alt="Foto Alumni">

                                        <?php else: ?>

                                            <span class="text-muted">
                                                Belum ada foto
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->nim); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->tahun_masuk); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->tahun_lulus); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->pekerjaan); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->email); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($row->alamat); ?>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('alumni/edit/'.$row->id_alumni); ?>"
                                               class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <a href="<?= site_url('alumni/hapus/'.$row->id_alumni); ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus data alumni ini?')">
                                                Hapus
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Belum ada data alumni.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- FOOTER -->
        <div class="ac-footer">
            © <?= date('Y'); ?> AlumniConnect. Buku Kontak Alumni.
        </div>

    </main>

</div>

</body>
</html>
