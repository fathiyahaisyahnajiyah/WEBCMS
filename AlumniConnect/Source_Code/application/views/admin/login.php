<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - AlumniConnect</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body class="ac-login-page">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="ac-login-card">

        <div class="text-center mb-4">

            <div class="ac-login-logo">
                AC
            </div>

            <h3 class="ac-login-title">
                AlumniConnect
            </h3>

            <p class="ac-login-subtitle">
                Login Administrator
            </p>

        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/auth/proses_login'); ?>" method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control ac-login-input"
                    placeholder="Masukkan username"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control ac-login-input"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" class="ac-login-submit">
                Login
            </button>

        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                © <?= date('Y'); ?> AlumniConnect
            </small>
        </div>

    </div>

</div>

</body>
</html>
