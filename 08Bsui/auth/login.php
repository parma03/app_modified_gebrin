<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMPEG SMAN 7 Bungo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #d6e4f0;
        }

        .login-box {
            margin-top: 80px;
        }
    </style>
</head>

<body>

    <div class="container login-box">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card" style="border: 2px solid #003580;">
                    <div class="card-header text-center" style="background-color: #003580; color: white;">
                        <h4 style="margin: 0px;">SIMPEG SMAN 7 BUNGO</h4>
                        <small>Sistem Informasi Penggajian Guru &amp; Staff</small>
                    </div>

                    <div class="card-body" style="padding: 25px;">

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/login">

                            <div class="mb-3">
                                <label>Username :</label><br>
                                <input type="text" name="username" class="form-control"
                                    placeholder="masukkan username"
                                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label>Password :</label><br>
                                <input type="password" name="password" id="pwInput" class="form-control"
                                    placeholder="masukkan password" required>
                            </div>

                            <div class="mb-3">
                                <input type="checkbox" id="showPass" onclick="togglePw()">
                                <label for="showPass">Tampilkan Password</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100" style="background-color:#003580;">
                                LOGIN
                            </button>

                        </form>

                        <div class="hint-box">
                            <strong><i class="bi bi-info-circle me-1"></i>Akun Default</strong>
                            Admin TU: <code>admin</code> / <code>admin123</code><br>
                            Kepala Sekolah: <code>kepala</code> / <code>kepala123</code><br>
                            Guru: <code>guru1</code> / <code>guru123</code>
                        </div>
                    </div>

                    <div class="card-footer text-center text-muted" style="font-size: 12px;">
                        &copy; <?= date('Y') ?> SMAN 7 Bungo
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePw() {
            var inp = document.getElementById('pwInput');
            if (inp.type === 'password') {
                inp.type = 'text';
            } else {
                inp.type = 'password';
            }
        }
    </script>
</body>

</html>