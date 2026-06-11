<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Error 404 - SIMPEG SMAN 7 Bungo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f0f0f0;">
<div class="container" style="margin-top: 80px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="border: 1px solid #ccc; text-align: center; padding: 30px;">
                <h1 style="font-size: 60px; color: #003580; font-weight: bold;">404</h1>
                <hr>
                <p style="font-size: 16px; color: #555;">
                    Halaman tidak ditemukan. Pastikan URL sudah benar.
                </p>
                <a href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/') ?>/dashboard" class="btn btn-primary" style="background-color:#003580;">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
