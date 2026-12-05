
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AlumniConnect - Buku Kontak Alumni</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body class="ac-dashboard">

    <!-- NAVBAR -->
    <nav class="ac-public-navbar">
        <div class="container d-flex justify-content-between align-items-center">

            <a class="ac-public-brand" href="<?= site_url('home'); ?>">
                <span class="ac-public-logo">AC</span>
                <span>AlumniConnect</span>
            </a>

            <a href="<?= site_url('auth'); ?>" class="btn ac-login-button">
                Login Admin
            </a>

        </div>
    </nav>


    <main class="container py-5">

        <!-- BAGIAN SAMBUTAN -->
        <section class="ac-public-hero">

            <div class="ac-hero-content">
                <span class="ac-hero-label">BUKU KONTAK ALUMNI</span>

                <h1>Terhubung Kembali dengan Alumni</h1>

                <p>
                    Temukan dan kenali kembali teman-teman alumni.
                    Jelajahi informasi alumni melalui AlumniConnect.
                </p>

                <a href="#daftar-alumni" class="btn ac-hero-button">
                    Lihat Daftar Alumni
                </a>
            </div>

        </section>


        <!-- DAFTAR ALUMNI -->
        <section class="ac-public-card" id="daftar-alumni">

            <div class="ac-public-card-header">

                <div>
                    <h3>Daftar Alumni</h3>
                    <p>Temukan informasi dan kontak alumni yang terdaftar.</p>
                </div>

                <div class="ac-total-label">
                    Total Data: <?= count($alumni); ?> Alumni
                </div>

            </div>


            <!-- PENCARIAN -->
            <div class="ac-search-wrapper">

                <span class="ac-search-icon">⌕</span>

                <input
                    type="text"
                    id="cariAlumni"
                    class="form-control ac-search-input"
                    placeholder="Cari berdasarkan nama atau NIM alumni...">

            </div>


            <!-- TABEL -->
            <div class="table-responsive">

                <table class="table ac-public-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Alumni</th>
                            <th>Foto</th>
                            <th>NIM</th>
                            <th>Tahun Masuk</th>
                            <th>Tahun Lulus</th>
                            <th>Pekerjaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelAlumni">

                        <?php if (!empty($alumni)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($alumni as $row): ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td class="fw-semibold">
                                        <?= html_escape($row->nama); ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($row->foto)): ?>

                                            <img
                                                src="<?= base_url('assets/uploads/alumni/' . $row->foto); ?>"
                                                width="60"
                                                height="60"
                                                style="object-fit: cover; border-radius: 9px;"
                                                alt="Foto Alumni">

                                        <?php else: ?>

                                            <span class="text-muted small">
                                                Belum ada foto
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td><?= html_escape($row->nim); ?></td>

                                    <td><?= html_escape($row->tahun_masuk); ?></td>

                                    <td><?= html_escape($row->tahun_lulus); ?></td>

                                    <td><?= html_escape($row->pekerjaan); ?></td>

                                    <td>
                                        <a
                                            href="<?= site_url('home/detail/'.$row->id_alumni); ?>"
                                            class="btn ac-detail-button btn-sm">
                                            Detail
                                        </a>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Belum ada data alumni.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <div id="hasilPencarianKosong" class="text-center text-muted py-4" style="display:none;">
                    Alumni yang dicari tidak ditemukan.
                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="ac-public-footer">
            © <?= date('Y'); ?> AlumniConnect. Buku Kontak Alumni.
        </footer>

    </main>


    <!-- FITUR PENCARIAN -->
    <script>
    document.getElementById('cariAlumni').addEventListener('keyup', function () {

        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tabelAlumni tr');
        let jumlahTampil = 0;

        rows.forEach(function (row) {

            let cocok = row.textContent.toLowerCase().includes(keyword);

            row.style.display = cocok ? '' : 'none';

            if (cocok) {
                jumlahTampil++;
            }

        });

        let pesanKosong = document.getElementById('hasilPencarianKosong');

        pesanKosong.style.display = jumlahTampil === 0 ? 'block' : 'none';

    });
    </script>

</body>
</html>
