<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= isset($alumni) ? 'Edit Alumni' : 'Tambah Alumni'; ?> - AlumniConnect
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body class="ac-dashboard">

<?php $is_edit = isset($alumni); ?>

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

            <a href="<?= site_url('alumni'); ?>" class="ac-menu-link">
                <span>♙</span>
                Data Alumni
            </a>

            <a href="<?= site_url('alumni/tambah'); ?>"
               class="ac-menu-link <?= !$is_edit ? 'active' : ''; ?>">
                <span>＋</span>
                Tambah Alumni
            </a>

            <?php if ($is_edit): ?>
                <a href="<?= site_url('alumni/edit/'.$alumni->id_alumni); ?>"
                   class="ac-menu-link active">
                    <span>✎</span>
                    Edit Alumni
                </a>
            <?php endif; ?>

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
                <h2><?= $is_edit ? 'Edit Alumni' : 'Tambah Alumni'; ?></h2>

                <p>
                    <?= $is_edit
                        ? 'Perbarui informasi profil alumni'
                        : 'Tambahkan informasi profil alumni baru'; ?>
                </p>
            </div>

            <div class="ac-admin-info">
                Administrator:
                <strong>
                    <?= html_escape($this->session->userdata('username')); ?>
                </strong>
            </div>

        </div>


        <!-- FORMULIR -->
        <div class="ac-content-card">

            <div class="ac-card-header">

                <div>
                    <h5>
                        <?= $is_edit ? 'Form Edit Alumni' : 'Form Tambah Alumni'; ?>
                    </h5>

                    <p>Lengkapi informasi alumni pada formulir berikut.</p>
                </div>

            </div>


            <!-- PESAN ERROR -->
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>


            <form action="<?= $is_edit
                ? site_url('alumni/update/' . $alumni->id_alumni)
                : site_url('alumni/simpan'); ?>"
                method="post"
                enctype="multipart/form-data">


                <!-- NAMA -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama lengkap alumni"
                        value="<?= html_escape(set_value('nama', $is_edit ? $alumni->nama : '')); ?>"
                        required>
                </div>


                <!-- NIM -->
                <div class="mb-3">
                    <label class="form-label">NIM</label>

                    <input
                        type="text"
                        name="nim"
                        class="form-control"
                        placeholder="Masukkan NIM alumni"
                        value="<?= html_escape(set_value('nim', $is_edit ? $alumni->nim : '')); ?>"
                        required>
                </div>


                <!-- TAHUN MASUK DAN LULUS -->
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Masuk</label>

                        <input
                            type="number"
                            name="tahun_masuk"
                            class="form-control"
                            placeholder="Contoh: 2023"
                            value="<?= html_escape(set_value('tahun_masuk', $is_edit ? $alumni->tahun_masuk : '')); ?>"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Lulus</label>

                        <input
                            type="number"
                            name="tahun_lulus"
                            class="form-control"
                            placeholder="Contoh: 2027"
                            value="<?= html_escape(set_value('tahun_lulus', $is_edit ? $alumni->tahun_lulus : '')); ?>"
                            required>
                    </div>

                </div>


                <!-- PEKERJAAN -->
                <div class="mb-3">
                    <label class="form-label">Pekerjaan</label>

                    <input
                        type="text"
                        name="pekerjaan"
                        class="form-control"
                        placeholder="Masukkan pekerjaan alumni"
                        value="<?= html_escape(set_value('pekerjaan', $is_edit ? $alumni->pekerjaan : '')); ?>">
                </div>


                <!-- NOMOR TELEPON -->
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>

                    <input
                        type="text"
                        name="no_telepon"
                        class="form-control"
                        placeholder="Masukkan nomor telepon"
                        value="<?= html_escape(set_value('no_telepon', $is_edit ? $alumni->no_telepon : '')); ?>">
                </div>


                <!-- EMAIL -->
                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan alamat email"
                        value="<?= html_escape(set_value('email', $is_edit ? $alumni->email : '')); ?>"
                        required>
                </div>


                <!-- ALAMAT -->
                <div class="mb-3">
                    <label class="form-label">Alamat</label>

                    <textarea
                        name="alamat"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan alamat lengkap"><?= html_escape(set_value('alamat', $is_edit ? $alumni->alamat : '')); ?></textarea>
                </div>


                <!-- FOTO -->
                <div class="mb-4">

                    <label class="form-label">Foto Alumni</label>

                    <?php if ($is_edit && !empty($alumni->foto)): ?>

                        <div class="mb-3">
                            <p class="text-muted mb-2">Foto saat ini:</p>

                            <img
                                src="<?= base_url('assets/uploads/alumni/' . $alumni->foto); ?>"
                                width="110"
                                height="110"
                                style="object-fit: cover; border-radius: 10px;"
                                alt="Foto Alumni">
                        </div>

                    <?php endif; ?>

                    <input
                        type="file"
                        name="foto"
                        class="form-control"
                        accept=".jpg,.jpeg,.png">

                    <small class="text-muted">
                        Format foto JPG, JPEG, atau PNG. Maksimal 2 MB.
                    </small>

                </div>


                <!-- TOMBOL -->
                <div class="d-flex gap-2 flex-wrap">

                    <button type="submit" class="btn ac-btn-primary">
                        <?= $is_edit ? 'Simpan Perubahan' : 'Simpan Data'; ?>
                    </button>

                    <a href="<?= site_url('alumni'); ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>


        <div class="ac-footer">
            © <?= date('Y'); ?> AlumniConnect. Buku Kontak Alumni.
        </div>

    </main>

</div>

</body>
</html>
