<?php
$title       = 'Laporan';
$pageTitle   = 'Laporan Penggajian & Absensi';
$breadcrumbs = ['Transaksi', 'Laporan'];

$isPriv  = in_array($_SESSION['user']['role'] ?? '', ['admin_tu', 'kepala_sekolah'], true);

function rpL(float $v): string
{
    return 'Rp ' . number_format($v, 2, ',', '.');
}

function bulanLabel(string $ym): string
{
    static $names = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember',
    ];
    [$y, $m] = explode('-', $ym);
    return ($names[$m] ?? $m) . ' ' . $y;
}

$mode    = $_GET['mode']    ?? 'bulanan';
$jenis   = $_GET['jenis']   ?? 'gaji';
$periode = $_GET['periode'] ?? date('Y-m');
$tahun   = $_GET['tahun']   ?? date('Y');

// Label judul yang tampil di header tabel
$periodeLabel = ($mode === 'tahunan') ? "Tahun {$tahun}" : bulanLabel($periode);

ob_start();
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4><i class="bi bi-bar-chart-line me-2 text-primary"></i>Laporan</h4>
        <p class="mb-0 text-muted small">
            <?= $isPriv ? 'Rekapitulasi penggajian dan kehadiran seluruh pegawai' : 'Data laporan Anda sendiri' ?>
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <!-- Tombol Cetak -->
        <a href="<?= base('/transaksi/laporan/cetak?' . http_build_query(array_filter([
                        'mode'    => $mode,
                        'jenis'   => $jenis,
                        'periode' => $mode === 'bulanan' ? $periode : null,
                        'tahun'   => $mode === 'tahunan' ? $tahun : null,
                    ]))) ?>"
            target="_blank"
            class="btn btn-outline-primary btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak
        </a>
        <!-- Tombol Export CSV -->
        <a href="<?= base('/transaksi/laporan/export?' . http_build_query(array_filter([
                        'mode'    => $mode,
                        'jenis'   => $jenis,
                        'periode' => $mode === 'bulanan' ? $periode : null,
                        'tahun'   => $mode === 'tahunan' ? $tahun : null,
                    ]))) ?>"
            class="btn btn-success btn-sm">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
    </div>
</div>

<!-- ── FILTER ────────────────────────────────── -->
<div class="card mb-3 mt-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center" id="filterForm">
            <!-- Mode: bulanan / tahunan -->
            <div class="col-auto">
                <select name="mode" id="filterMode" class="form-select form-select-sm"
                    onchange="togglePeriodeInput(this.value)">
                    <option value="bulanan" <?= $mode === 'bulanan' ? 'selected' : '' ?>>Per Bulan</option>
                    <option value="tahunan" <?= $mode === 'tahunan' ? 'selected' : '' ?>>Per Tahun</option>
                </select>
            </div>

            <!-- Jenis -->
            <div class="col-auto">
                <select name="jenis" class="form-select form-select-sm">
                    <option value="gaji" <?= $jenis === 'gaji'    ? 'selected' : '' ?>>Penggajian</option>
                    <option value="absensi" <?= $jenis === 'absensi' ? 'selected' : '' ?>>Absensi</option>
                </select>
            </div>

            <!-- Input periode (bulanan) -->
            <div class="col-auto" id="inputBulanan" <?= $mode !== 'bulanan' ? 'style="display:none"' : '' ?>>
                <input type="month" name="periode" class="form-control form-control-sm"
                    value="<?= htmlspecialchars($periode) ?>">
            </div>

            <!-- Input tahun (tahunan) -->
            <div class="col-auto" id="inputTahunan" <?= $mode !== 'tahunan' ? 'style="display:none"' : '' ?>>
                <input type="number" name="tahun" class="form-control form-control-sm"
                    style="width:100px"
                    min="2000" max="<?= date('Y') + 1 ?>"
                    value="<?= htmlspecialchars($tahun) ?>">
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
            </div>
        </form>

        <script>
            function togglePeriodeInput(mode) {
                document.getElementById('inputBulanan').style.display = (mode === 'bulanan') ? '' : 'none';
                document.getElementById('inputTahunan').style.display = (mode === 'tahunan') ? '' : 'none';
            }
        </script>
    </div>
</div>

<?php if ($mode === 'bulanan'): ?>
    <!-- ════════════════════════════════════════
         MODE BULANAN
    ════════════════════════════════════════ -->

    <!-- Tab navigasi -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $jenis === 'gaji' ? 'active' : '' ?>"
                href="?mode=bulanan&jenis=gaji&periode=<?= urlencode($periode) ?>">
                <i class="bi bi-cash-coin me-1"></i>Penggajian
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $jenis === 'absensi' ? 'active' : '' ?>"
                href="?mode=bulanan&jenis=absensi&periode=<?= urlencode($periode) ?>">
                <i class="bi bi-calendar-check me-1"></i>Absensi
            </a>
        </li>
    </ul>

    <?php if ($jenis === 'gaji'): ?>
        <!-- ── Laporan Gaji Bulanan ── -->
        <?php
        $totalGajiPokok = array_sum(array_column($laporanGaji, 'gaji_pokok'));
        $totalTunjangan = array_sum(array_column($laporanGaji, 'tunjangan'));
        $totalPotonganA = array_sum(array_column($laporanGaji, 'potongan_absensi'));
        $totalPotonganP = array_sum(array_column($laporanGaji, 'potongan_pegawai'));
        $totalPotonganL = array_sum(array_column($laporanGaji, 'potongan_lain'));
        $totalGaji      = array_sum(array_column($laporanGaji, 'total_gaji'));
        $totalDibayar   = count(array_filter($laporanGaji, fn($r) => $r['status'] === 'dibayar'));
        $totalPending   = count($laporanGaji) - $totalDibayar;
        ?>

        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-primary fw-bold fs-5"><?= count($laporanGaji) ?></div>
                    <div class="small text-muted">Pegawai</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-success fw-bold"><?= rpL($totalGaji) ?></div>
                    <div class="small text-muted">Total Gaji</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-success fw-bold"><?= $totalDibayar ?></div>
                    <div class="small text-muted">Sudah Dibayar</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-warning fw-bold"><?= $totalPending ?></div>
                    <div class="small text-muted">Pending</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Laporan Penggajian &bull; <span class="text-muted fw-normal"><?= $periodeLabel ?></span></h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th>Golongan</th>
                                <th class="text-end">Gaji Pokok</th>
                                <th class="text-end">Tunjangan</th>
                                <th class="text-end">Pot. Absensi</th>
                                <th class="text-end">Pot. Pegawai</th>
                                <th class="text-end">Pot. Lain</th>
                                <th class="text-end">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporanGaji)): ?>
                                <tr>
                                    <td colspan="11" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($laporanGaji as $i => $row): ?>
                                    <tr>
                                        <td class="text-muted small"><?= $i + 1 ?></td>
                                        <td class="fw-semibold small"><?= htmlspecialchars($row['nama']) ?></td>
                                        <td class="small text-muted"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                        <td class="small"><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                        <td class="small text-muted"><?= htmlspecialchars($row['kode_golongan'] ?? '-') ?></td>
                                        <td class="text-end small"><?= rpL((float)$row['gaji_pokok']) ?></td>
                                        <td class="text-end small text-success"><?= rpL((float)$row['tunjangan']) ?></td>
                                        <td class="text-end small text-danger"><?= rpL((float)$row['potongan_absensi']) ?></td>
                                        <td class="text-end small text-danger"><?= rpL((float)($row['potongan_pegawai'] ?? 0)) ?></td>
                                        <td class="text-end small text-danger"><?= rpL((float)$row['potongan_lain']) ?></td>
                                        <td class="text-end fw-bold small"><?= rpL((float)$row['total_gaji']) ?></td>
                                        <td>
                                            <?php if ($row['status'] === 'dibayar'): ?>
                                                <span class="badge bg-success">Dibayar</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($laporanGaji)): ?>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="5" class="text-end">TOTAL</td>
                                    <td class="text-end small"><?= rpL($totalGajiPokok) ?></td>
                                    <td class="text-end small text-success"><?= rpL($totalTunjangan) ?></td>
                                    <td class="text-end small text-danger"><?= rpL($totalPotonganA) ?></td>
                                    <td class="text-end small text-danger"><?= rpL($totalPotonganP) ?></td>
                                    <td class="text-end small text-danger"><?= rpL($totalPotonganL) ?></td>
                                    <td class="text-end"><?= rpL($totalGaji) ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- ── Laporan Absensi Bulanan ── -->
        <?php
        $totalHadir      = array_sum(array_column($laporanAbsensi, 'hadir'));
        $totalTerlambat  = array_sum(array_column($laporanAbsensi, 'terlambat'));
        $totalIzin       = array_sum(array_column($laporanAbsensi, 'izin'));
        $totalSakit      = array_sum(array_column($laporanAbsensi, 'sakit'));
        $totalAlpha      = array_sum(array_column($laporanAbsensi, 'alpha'));
        $totalPotAbsensi = array_sum(array_column($laporanAbsensi, 'total_potongan'));
        ?>
        <div class="row g-3 mb-3">
            <?php foreach (
                [
                    ['text-success', 'check-circle',  'Total Hadir',  $totalHadir],
                    ['text-primary', 'clock-history',  'Total Terlambat', $totalTerlambat],
                    ['text-warning', 'calendar-x',    'Total Izin',   $totalIzin],
                    ['text-info',    'heart-pulse',    'Total Sakit',  $totalSakit],
                    ['text-danger',  'x-circle',       'Total Alpha',  $totalAlpha],
                ] as [$cls, $icon, $label, $val]
            ): ?>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <div class="<?= $cls ?> fw-bold fs-5"><?= $val ?></div>
                        <div class="small text-muted"><i class="bi bi-<?= $icon ?> me-1"></i><?= $label ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Laporan Absensi &bull; <span class="text-muted fw-normal"><?= $periodeLabel ?></span></h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Terlambat</th>
                                <th class="text-center">Izin</th>
                                <th class="text-center">Sakit</th>
                                <th class="text-center">Alpha</th>
                                <th class="text-center">Total Hari</th>
                                <th class="text-end">Potongan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporanAbsensi)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($laporanAbsensi as $i => $row): ?>
                                    <tr>
                                        <td class="text-muted small"><?= $i + 1 ?></td>
                                        <td class="fw-semibold small"><?= htmlspecialchars($row['nama']) ?></td>
                                        <td class="small text-muted"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                        <td class="small"><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                        <td class="text-center"><span class="badge bg-success"><?= $row['hadir'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-primary"><?= $row['terlambat'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-warning text-dark"><?= $row['izin'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-info text-dark"><?= $row['sakit'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-danger"><?= $row['alpha'] ?? 0 ?></span></td>
                                        <td class="text-center small"><?= ($row['hadir'] ?? 0) + ($row['terlambat'] ?? 0) + ($row['izin'] ?? 0) + ($row['sakit'] ?? 0) + ($row['alpha'] ?? 0) ?></td>
                                        <td class="text-end small <?= $row['total_potongan'] > 0 ? 'text-danger fw-semibold' : 'text-muted' ?>">
                                            <?= $row['total_potongan'] > 0 ? rpL((float)$row['total_potongan']) : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($laporanAbsensi)): ?>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="4" class="text-end">TOTAL</td>
                                    <td class="text-center"><?= $totalHadir ?></td>
                                    <td class="text-center"><?= $totalTerlambat ?></td>
                                    <td class="text-center"><?= $totalIzin ?></td>
                                    <td class="text-center"><?= $totalSakit ?></td>
                                    <td class="text-center"><?= $totalAlpha ?></td>
                                    <td class="text-center"><?= $totalHadir + $totalTerlambat + $totalIzin + $totalSakit + $totalAlpha ?></td>
                                    <td class="text-end text-danger"><?= rpL($totalPotAbsensi) ?></td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php else: ?>
    <!-- ════════════════════════════════════════
         MODE TAHUNAN
    ════════════════════════════════════════ -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $jenis === 'gaji' ? 'active' : '' ?>"
                href="?mode=tahunan&jenis=gaji&tahun=<?= urlencode($tahun) ?>">
                <i class="bi bi-cash-coin me-1"></i>Penggajian
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $jenis === 'absensi' ? 'active' : '' ?>"
                href="?mode=tahunan&jenis=absensi&tahun=<?= urlencode($tahun) ?>">
                <i class="bi bi-calendar-check me-1"></i>Absensi
            </a>
        </li>
    </ul>

    <?php if ($jenis === 'gaji'): ?>
        <!-- ── Laporan Gaji Tahunan ── -->
        <?php
        $totalGajiTahunan = array_sum(array_column($laporanGajiTahunan, 'total_gaji'));
        ?>
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-primary fw-bold fs-5"><?= count(array_unique(array_column($laporanGajiTahunan, 'user_id'))) ?></div>
                    <div class="small text-muted">Pegawai</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-primary fw-bold"><?= count($laporanGajiTahunan) ?></div>
                    <div class="small text-muted">Total Entri</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-success fw-bold"><?= rpL($totalGajiTahunan) ?></div>
                    <div class="small text-muted">Total Gaji Setahun</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm text-center py-3">
                    <div class="text-info fw-bold"><?= count(array_filter($laporanGajiTahunan, fn($r) => $r['status'] === 'dibayar')) ?></div>
                    <div class="small text-muted">Sudah Dibayar</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Laporan Penggajian Tahunan &bull; <span class="text-muted fw-normal"><?= $periodeLabel ?></span></h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th>Periode</th>
                                <th class="text-end">Gaji Pokok</th>
                                <th class="text-end">Tunjangan</th>
                                <th class="text-end">Potongan</th>
                                <th class="text-end">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporanGajiTahunan)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($laporanGajiTahunan as $i => $row): ?>
                                    <tr>
                                        <td class="text-muted small"><?= $i + 1 ?></td>
                                        <td class="fw-semibold small"><?= htmlspecialchars($row['nama']) ?></td>
                                        <td class="small text-muted"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                        <td class="small"><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                        <td class="small text-muted"><?= bulanLabel($row['periode']) ?></td>
                                        <td class="text-end small"><?= rpL((float)$row['gaji_pokok']) ?></td>
                                        <td class="text-end small text-success"><?= rpL((float)$row['tunjangan']) ?></td>
                                        <td class="text-end small text-danger"><?= rpL((float)($row['potongan_absensi'] + $row['potongan_lain'])) ?></td>
                                        <td class="text-end fw-bold small"><?= rpL((float)$row['total_gaji']) ?></td>
                                        <td><?php if ($row['status'] === 'dibayar'): ?>
                                                <span class="badge bg-success">Dibayar</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($laporanGajiTahunan)): ?>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="8" class="text-end">TOTAL SETAHUN</td>
                                    <td class="text-end"><?= rpL($totalGajiTahunan) ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- ── Laporan Absensi Tahunan (rekap) ── -->
        <?php
        $rTotHadir     = array_sum(array_column($rekapAbsensiTahunan, 'hadir'));
        $rTotTerlambat = array_sum(array_column($rekapAbsensiTahunan, 'terlambat'));
        $rTotIzin  = array_sum(array_column($rekapAbsensiTahunan, 'izin'));
        $rTotSakit = array_sum(array_column($rekapAbsensiTahunan, 'sakit'));
        $rTotAlpha = array_sum(array_column($rekapAbsensiTahunan, 'alpha'));
        $rTotPot   = array_sum(array_column($rekapAbsensiTahunan, 'total_potongan'));
        ?>
        <div class="row g-3 mb-3">
            <?php foreach (
                [
                    ['text-success', 'check-circle', 'Total Hadir', $rTotHadir],
                    ['text-primary', 'clock-history', 'Total Terlambat', $rTotTerlambat],
                    ['text-warning', 'calendar-x',   'Total Izin',  $rTotIzin],
                    ['text-info',    'heart-pulse',   'Total Sakit', $rTotSakit],
                    ['text-danger',  'x-circle',      'Total Alpha', $rTotAlpha],
                ] as [$cls, $icon, $label, $val]
            ): ?>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <div class="<?= $cls ?> fw-bold fs-5"><?= $val ?></div>
                        <div class="small text-muted"><i class="bi bi-<?= $icon ?> me-1"></i><?= $label ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Rekap Absensi Tahunan &bull; <span class="text-muted fw-normal"><?= $periodeLabel ?></span></h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Jabatan</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Terlambat</th>
                                <th class="text-center">Izin</th>
                                <th class="text-center">Sakit</th>
                                <th class="text-center">Alpha</th>
                                <th class="text-center">Total</th>
                                <th class="text-end">Potongan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rekapAbsensiTahunan)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rekapAbsensiTahunan as $i => $row): ?>
                                    <tr>
                                        <td class="text-muted small"><?= $i + 1 ?></td>
                                        <td class="fw-semibold small"><?= htmlspecialchars($row['nama']) ?></td>
                                        <td class="small text-muted"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                        <td class="small"><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                        <td class="text-center"><span class="badge bg-success"><?= $row['hadir'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-primary"><?= $row['terlambat'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-warning text-dark"><?= $row['izin'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-info text-dark"><?= $row['sakit'] ?? 0 ?></span></td>
                                        <td class="text-center"><span class="badge bg-danger"><?= $row['alpha'] ?? 0 ?></span></td>
                                        <td class="text-center small"><?= ($row['hadir'] ?? 0) + ($row['terlambat'] ?? 0) + ($row['izin'] ?? 0) + ($row['sakit'] ?? 0) + ($row['alpha'] ?? 0) ?></td>
                                        <td class="text-end small <?= $row['total_potongan'] > 0 ? 'text-danger fw-semibold' : 'text-muted' ?>">
                                            <?= $row['total_potongan'] > 0 ? rpL((float)$row['total_potongan']) : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($rekapAbsensiTahunan)): ?>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="4" class="text-end">TOTAL</td>
                                    <td class="text-center"><?= $rTotHadir ?></td>
                                    <td class="text-center"><?= $rTotTerlambat ?></td>
                                    <td class="text-center"><?= $rTotIzin ?></td>
                                    <td class="text-center"><?= $rTotSakit ?></td>
                                    <td class="text-center"><?= $rTotAlpha ?></td>
                                    <td class="text-center"><?= $rTotHadir + $rTotTerlambat + $rTotIzin + $rTotSakit + $rTotAlpha ?></td>
                                    <td class="text-end text-danger"><?= rpL($rTotPot) ?></td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require BASE_PATH . '/08Bsui/layouts/app.php';
?>