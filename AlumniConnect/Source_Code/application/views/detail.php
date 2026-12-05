
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Alumni - AlumniConnect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body class="ac-detail-page">

<nav class="ac-home-navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="ac-home-brand text-decoration-none" href="<?= site_url('home'); ?>">
            <span class="ac-home-logo">AC</span>
            AlumniConnect
        </a>

        <a href="<?= site_url('home'); ?>" class="ac-login-btn text-decoration-none">
            Kembali ke Beranda
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="ac-detail-heading mb-4">
        <h2>Profil Alumni</h2>
        <p>Informasi lengkap mengenai data alumni.</p>
    </div>

    <div class="ac-detail-card">

        <div class="ac-detail-profile">
            <?php if (!empty($alumni->foto)): ?>
                <img
                    src="<?= base_url('assets/uploads/alumni/' . $alumni->foto); ?>"
                    alt="Foto <?= html_escape($alumni->nama); ?>"
                    class="ac-detail-photo">
            <?php else: ?>
                <div class="ac-detail-no-photo">
                    Belum ada foto
                </div>
            <?php endif; ?>

            <h3><?= html_escape($alumni->nama); ?></h3>
            <p>NIM: <?= html_escape($alumni->nim); ?></p>
        </div>

        <div class="ac-detail-information">
            <h5>Informasi Alumni</h5>

            <div class="ac-detail-row">
                <span>Nama Lengkap</span>
                <strong><?= html_escape($alumni->nama); ?></strong>
            </div>

            <div class="ac-detail-row">
                <span>NIM</span>
                <strong><?= html_escape($alumni->nim); ?></strong>
            </div>

            <div class="ac-detail-row">
                <span>Tahun Masuk</span>
                <strong><?= html_escape($alumni->tahun_masuk); ?></strong>
            </div>

            <div class="ac-detail-row">
                <span>Tahun Lulus</span>
                <strong><?= html_escape($alumni->tahun_lulus); ?></strong>
            </div>

            <div class="ac-detail-row">
                <span>Pekerjaan</span>
                <strong><?= html_escape($alumni->pekerjaan); ?></strong>
            </div>

            <div class="ac-detail-row">
                <span>Nomor Telepon</span>
                <strong><?= html_escape($alumni->no_telepon); ?></strong>
            </div>

            <div class="ac-detail-row">
                <span>Email</span>
                <strong><?= html_escape($alumni->email); ?></strong>
            </div>

            <div class="ac-detail-row">
                <span>Alamat</span>
                <strong><?= html_escape($alumni->alamat); ?></strong>
            </div>
        </div>

        <div class="ac-detail-actions">
            <a href="<?= site_url('home'); ?>" class="ac-detail-back">
                ← Kembali ke Daftar Alumni
            </a>
        </div>

    </div>
</div>

<footer class="ac-home-footer">
    <p>© <?= date('Y'); ?> AlumniConnect. All Rights Reserved.</p>
</footer>

</body>
</html>
