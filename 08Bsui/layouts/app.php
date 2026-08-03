<?php
// layouts/app.php - Main layout wrapper
$user = $_SESSION['user'] ?? [];
$role = $user['role'] ?? '';
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

function isActive(string $path): string
{
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $basePath   = dirname($scriptName);
    $currentPath = str_replace($basePath, '', strtok($requestUri, '?'));
    return str_starts_with($currentPath, $path) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'SIMPEG') ?> - SMAN 7 Bungo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f0f0;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 16px;
        }

        .sidebar {
            background-color: #003580;
            min-height: 100vh;
            padding-top: 10px;
            width: 220px;
            position: fixed;
            top: 56px;
            left: 0;
            overflow-y: auto;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 8px 15px;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar a:hover {
            background-color: #0056b3;
        }

        .sidebar a.active {
            background-color: #0069d9;
            font-weight: bold;
        }

        .sidebar .menu-title {
            color: #aac4e8;
            font-size: 11px;
            padding: 10px 15px 3px 15px;
            text-transform: uppercase;
            border-top: 1px solid #1a4d8f;
            margin-top: 5px;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
            margin-top: 56px;
        }

        .card {
            border: 1px solid #cccccc;
            border-radius: 4px;
        }

        .card-header {
            background-color: #003580;
            color: white;
            font-weight: bold;
            border-radius: 0px;
        }

        .table th {
            background-color: #e9ecef;
        }

        .page-header {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #003580;
        }

        .page-header h4 {
            color: #003580;
            margin: 0;
        }

        .page-header p {
            color: #666;
            margin: 3px 0 0;
            font-size: 13px;
        }

        .stat-card {
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 15px;
            background-color: white;
            text-align: center;
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #003580;
        }

        .stat-card .stat-label {
            font-size: 12px;
            color: #555;
        }

        .gaji-formula {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            font-size: 13px;
        }

        .modal-header {
            background-color: #003580;
            color: white;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        @media print {

            .sidebar,
            .navbar,
            .no-print {
                display: none !important;
            }

            .main-content {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR ATAS -->
    <nav class="navbar navbar-dark fixed-top" style="background-color: #003580; padding: 8px 15px;">
        <div class="d-flex align-items-center">
            <span class="navbar-brand mb-0">
                <i class="bi bi-building"></i> SIMPEG - SMAN 7 Bungo
            </span>
        </div>
        <div class="ms-auto text-white" style="font-size: 13px;">
            Halo, <strong><?= htmlspecialchars($user['nama'] ?? 'User') ?></strong>
            &nbsp;|&nbsp;
            <a href="<?= base('/logout') ?>" class="text-white">Keluar</a>
        </div>
    </nav>

    <!-- SIDEBAR KIRI -->
    <div class="sidebar">

        <div class="menu-title">Menu Utama</div>
        <a href="<?= base('/dashboard') ?>" class="<?= isActive('/dashboard') ?>">
            &nbsp;<i class="bi bi-house"></i> Dashboard
        </a>

        <?php if (in_array($role, ['admin_tu', 'admin', 'superadmin'])): ?>
            <div class="menu-title">Master Data</div>
            <a href="<?= base('/master/user') ?>" class="<?= isActive('/master/user') ?>">
                &nbsp;<i class="bi bi-people"></i> Data Pegawai
            </a>
            <a href="<?= base('/master/jabatan') ?>" class="<?= isActive('/master/jabatan') ?>">
                &nbsp;<i class="bi bi-briefcase"></i> Jabatan
            </a>
            <a href="<?= base('/master/golongan') ?>" class="<?= isActive('/master/golongan') ?>">
                &nbsp;<i class="bi bi-list-ol"></i> Golongan &amp; Gaji
            </a>
            <a href="<?= base('/master/jenis_tunjangan') ?>" class="<?= isActive('/master/jenis_tunjangan') ?>">
                &nbsp;<i class="bi bi-award"></i> Jenis Tunjangan
            </a>
            <a href="<?= base('/master/pegawai_tunjangan') ?>" class="<?= isActive('/master/pegawai_tunjangan') ?>">
                &nbsp;<i class="bi bi-people"></i> Tunjangan Pegawai
            </a>
            <a href="<?= base('/master/jenis_potongan') ?>" class="<?= isActive('/master/jenis_potongan') ?>">
                &nbsp;<i class="bi bi-dash-circle"></i> Jenis Potongan
            </a>
            <a href="<?= base('/master/pegawai_potongan') ?>" class="<?= isActive('/master/pegawai_potongan') ?>">
                &nbsp;<i class="bi bi-people-fill"></i> Potongan Pegawai
            </a>
        <?php endif; ?>

        <?php if (in_array($role, ['admin_tu', 'kepala_sekolah', 'admin', 'superadmin'])): ?>
            <div class="menu-title">Transaksi</div>
            <a href="<?= base('/transaksi/absensi') ?>" class="<?= isActive('/transaksi/absensi') ?>">
                &nbsp;<i class="bi bi-calendar-check"></i> Absensi
            </a>
            <a href="<?= base('/transaksi/penggajian') ?>" class="<?= isActive('/transaksi/penggajian') ?>">
                &nbsp;<i class="bi bi-cash"></i> Penggajian
            </a>
            <a href="<?= base('/transaksi/laporan') ?>" class="<?= isActive('/transaksi/laporan') ?>">
                &nbsp;<i class="bi bi-file-text"></i> Laporan
            </a>
        <?php else: ?>
            <div class="menu-title">Menu Saya</div>
            <a href="<?= base('/transaksi/absensi') ?>" class="<?= isActive('/transaksi/absensi') ?>">
                &nbsp;<i class="bi bi-calendar-check"></i> Absensi Saya
            </a>
            <a href="<?= base('/transaksi/penggajian') ?>" class="<?= isActive('/transaksi/penggajian') ?>">
                &nbsp;<i class="bi bi-cash"></i> Slip Gaji Saya
            </a>
            <a href="<?= base('/transaksi/laporan') ?>" class="<?= isActive('/transaksi/laporan') ?>">
                &nbsp;<i class="bi bi-file-text"></i> Laporan Saya
            </a>
        <?php endif; ?>

        <div class="menu-title">Akun</div>
        <a href="<?= base('/profile') ?>" class="<?= isActive('/profile') ?>">
            &nbsp;<i class="bi bi-person"></i> Profil Saya
        </a>
        <a href="<?= base('/logout') ?>" style="color: #ffaaaa;">
            &nbsp;<i class="bi bi-box-arrow-right"></i> Keluar
        </a>

    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">

        <!-- Breadcrumb -->
        <?php if (!empty($breadcrumbs)): ?>
            <nav aria-label="breadcrumb" style="margin-bottom: 10px;">
                <ol class="breadcrumb" style="font-size: 13px; background: none; padding: 0; margin: 0;">
                    <li class="breadcrumb-item"><a href="<?= base('/dashboard') ?>">Home</a></li>
                    <?php foreach ($breadcrumbs as $i => $bc): ?>
                        <?php if ($i < count($breadcrumbs) - 1): ?>
                            <li class="breadcrumb-item"><a href="#"><?= htmlspecialchars($bc) ?></a></li>
                        <?php else: ?>
                            <li class="breadcrumb-item active"><?= htmlspecialchars($bc) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>

        <?= $content ?? '' ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts
        document.querySelectorAll('.alert-auto-dismiss').forEach(function(el) {
            setTimeout(function() {
                el.style.display = 'none';
            }, 4000);
        });
    </script>
</body>

</html>