<?php
// ─────────────────────────────────────────────────────────────
//  cetak.php – Halaman Cetak Laporan (print-friendly, no layout)
//  URL: /transaksi/laporan/cetak?mode=bulanan&jenis=gaji&periode=2025-04
//       /transaksi/laporan/cetak?mode=tahunan&jenis=absensi&tahun=2025
// ─────────────────────────────────────────────────────────────

function rpC(float $v): string
{
    return 'Rp ' . number_format($v, 2, ',', '.');
}

function bulanNama(string $ym): string
{
    static $nm = [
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
    [$y, $m] = explode('-', $ym . '-00');
    return ($nm[$m] ?? $m) . ' ' . $y;
}

$mode    = $_GET['mode']    ?? 'bulanan';
$jenis   = $_GET['jenis']   ?? 'gaji';
$periode = $_GET['periode'] ?? date('Y-m');
$tahun   = $_GET['tahun']   ?? date('Y');

$user    = $_SESSION['user'] ?? [];
$isPriv  = in_array($user['role'] ?? '', ['admin_tu', 'kepala_sekolah'], true);

// Judul laporan
$judulPeriode = ($mode === 'tahunan') ? "Tahun {$tahun}" : bulanNama($periode);
$judulJenis   = $jenis === 'gaji' ? 'Penggajian' : 'Absensi';
$judulMode    = $mode === 'tahunan' ? 'Tahunan' : 'Bulanan';
$judulLaporan = "Laporan {$judulJenis} {$judulMode} – {$judulPeriode}";

// Identitas sekolah (sesuaikan jika ada config)
$namaSekolah = defined('APP_SCHOOL_NAME') ? APP_SCHOOL_NAME : 'SMAN 7 Bungo';
$alamatSekolah = defined('APP_SCHOOL_ADDR') ? APP_SCHOOL_ADDR : 'Kabupaten Bungo, Provinsi Jambi';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($judulLaporan) ?> – <?= htmlspecialchars($namaSekolah) ?></title>
    <style>
        /* ── Reset ─────────────────── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #111;
            background: #fff;
        }

        /* ── Wrapper ───────────────── */
        .wrap {
            max-width: 960px;
            margin: 0 auto;
            padding: 20px 24px;
        }

        /* ── Kop surat ─────────────── */
        .kop {
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 3px double #111;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop-logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .kop-logo-placeholder {
            width: 64px;
            height: 64px;
            border: 1px solid #999;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9pt;
            color: #666;
            text-align: center;
            flex-shrink: 0;
        }

        .kop-text h2 {
            font-size: 14pt;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .kop-text p {
            font-size: 9pt;
            color: #444;
            margin-top: 2px;
        }

        /* ── Judul laporan ─────────── */
        .report-title {
            text-align: center;
            margin: 10px 0 4px;
        }

        .report-title h3 {
            font-size: 13pt;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .report-title p {
            font-size: 9.5pt;
            color: #555;
        }

        .divider {
            border: none;
            border-top: 1px solid #888;
            margin: 8px 0 14px;
        }

        /* ── Info baris ────────────── */
        .meta {
            font-size: 9.5pt;
            margin-bottom: 12px;
        }

        .meta span {
            margin-right: 24px;
        }

        .meta b {
            color: #111;
        }

        /* ── Tabel ─────────────────── */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 9.5pt;
        }

        th,
        td {
            border: 1px solid #bbb;
            padding: 4px 6px;
            vertical-align: middle;
        }

        thead th {
            background: #e8e8e8;
            text-align: center;
            font-weight: 700;
        }

        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        tfoot td {
            background: #e8e8e8;
            font-weight: 700;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-red {
            color: #c00;
        }

        .text-green {
            color: #060;
        }

        .badge-status {
            display: inline-block;
            padding: 1px 7px;
            border-radius: 4px;
            font-size: 8.5pt;
            font-weight: 700;
        }

        .badge-dibayar {
            background: #d4edda;
            color: #155724;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        /* ── Summary cards ─────────── */
        .summary {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .summary-card {
            flex: 1 1 140px;
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
        }

        .summary-card .val {
            font-size: 14pt;
            font-weight: 700;
        }

        .summary-card .lbl {
            font-size: 8.5pt;
            color: #555;
            margin-top: 2px;
        }

        .green {
            color: #155724;
        }

        .red {
            color: #721c24;
        }

        .blue {
            color: #004085;
        }

        .warn {
            color: #856404;
        }

        /* ── Tanda tangan ──────────── */
        .ttd {
            display: flex;
            justify-content: flex-end;
            margin-top: 24px;
            gap: 60px;
        }

        .ttd-box {
            text-align: center;
        }

        .ttd-box .ttd-place {
            font-size: 9.5pt;
        }

        .ttd-box .ttd-space {
            height: 60px;
        }

        .ttd-box .ttd-name {
            font-weight: 700;
            font-size: 10pt;
            border-top: 1px solid #333;
            padding-top: 4px;
            min-width: 160px;
        }

        .ttd-box .ttd-role {
            font-size: 9pt;
            color: #555;
        }

        /* ── Footer ────────────────── */
        .print-footer {
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            font-size: 8.5pt;
            color: #888;
            text-align: center;
        }

        /* ── Print media ───────────── */
        @media print {
            body {
                font-size: 10pt;
            }

            .no-print {
                display: none !important;
            }

            .wrap {
                padding: 0;
                max-width: 100%;
            }

            @page {
                margin: 1.5cm 1.5cm 1.5cm 2cm;
            }
        }
    </style>
</head>

<body>
    <div class="wrap">

        <!-- ── TOMBOL AKSI (tersembunyi saat cetak) ── -->
        <div class="no-print" style="margin-bottom:14px; display:flex; gap:8px; flex-wrap:wrap;">
            <button onclick="window.print()"
                style="padding:7px 18px; background:#2563eb; color:#fff; border:none; border-radius:5px; cursor:pointer; font-size:10pt;">
                🖨️ Cetak / Save PDF
            </button>
            <button onclick="window.close()"
                style="padding:7px 14px; background:#6b7280; color:#fff; border:none; border-radius:5px; cursor:pointer; font-size:10pt;">
                ✕ Tutup
            </button>
            <a href="<?= base('/transaksi/laporan/export?' . http_build_query(array_filter([
                            'mode'    => $mode,
                            'jenis'   => $jenis,
                            'periode' => $mode === 'bulanan' ? $periode : null,
                            'tahun'   => $mode === 'tahunan' ? $tahun : null,
                        ]))) ?>"
                style="padding:7px 14px; background:#16a34a; color:#fff; text-decoration:none; border-radius:5px; font-size:10pt;">
                ⬇ Export CSV
            </a>
        </div>

        <!-- ── KOP SURAT ── -->
        <div class="kop">
            <div class="kop-logo-placeholder">LOGO</div>
            <div class="kop-text">
                <h2>Pemerintah Kabupaten Bungo<br>Dinas Pendidikan</h2>
                <p><?= htmlspecialchars($namaSekolah) ?></p>
                <p><?= htmlspecialchars($alamatSekolah) ?></p>
            </div>
        </div>

        <!-- ── JUDUL ── -->
        <div class="report-title">
            <h3><?= htmlspecialchars($judulLaporan) ?></h3>
            <p>Dicetak oleh: <?= htmlspecialchars($user['nama'] ?? '-') ?> &nbsp;|&nbsp; Tanggal cetak: <?= date('d F Y, H:i') ?> WIB</p>
        </div>
        <hr class="divider">

        <!-- ── KONTEN LAPORAN ── -->

        <?php if ($mode === 'bulanan'): ?>
            <?php if ($jenis === 'gaji'): ?>
                <?php /* ─── GAJI BULANAN ─── */
                $tGajiPokok = array_sum(array_column($laporanGaji, 'gaji_pokok'));
                $tTunjangan = array_sum(array_column($laporanGaji, 'tunjangan'));
                $tPotA      = array_sum(array_column($laporanGaji, 'potongan_absensi'));
                $tPotP      = array_sum(array_column($laporanGaji, 'potongan_pegawai'));
                $tPotL      = array_sum(array_column($laporanGaji, 'potongan_lain'));
                $tTotal     = array_sum(array_column($laporanGaji, 'total_gaji'));
                $nDibayar   = count(array_filter($laporanGaji, fn($r) => $r['status'] === 'dibayar'));
                ?>
                <div class="summary">
                    <div class="summary-card">
                        <div class="val blue"><?= count($laporanGaji) ?></div>
                        <div class="lbl">Pegawai</div>
                    </div>
                    <div class="summary-card">
                        <div class="val green"><?= rpC($tTotal) ?></div>
                        <div class="lbl">Total Gaji</div>
                    </div>
                    <div class="summary-card">
                        <div class="val red"><?= rpC($tPotA + $tPotP + $tPotL) ?></div>
                        <div class="lbl">Total Potongan</div>
                    </div>
                    <div class="summary-card">
                        <div class="val green"><?= $nDibayar ?></div>
                        <div class="lbl">Sudah Dibayar</div>
                    </div>
                    <div class="summary-card">
                        <div class="val warn"><?= count($laporanGaji) - $nDibayar ?></div>
                        <div class="lbl">Pending</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width:30px">#</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Gol.</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Pot. Absensi</th>
                            <th>Pot. Pegawai</th>
                            <th>Pot. Lain</th>
                            <th>Total Gaji</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporanGaji)): ?>
                            <tr>
                                <td colspan="11" class="text-center" style="padding:12px; color:#888;">Tidak ada data</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($laporanGaji as $i => $row): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['kode_golongan'] ?? '-') ?></td>
                                    <td class="text-end"><?= rpC((float)$row['gaji_pokok']) ?></td>
                                    <td class="text-end text-green"><?= rpC((float)$row['tunjangan']) ?></td>
                                    <td class="text-end text-red"><?= rpC((float)$row['potongan_absensi']) ?></td>
                                    <td class="text-end text-red"><?= rpC((float)($row['potongan_pegawai'] ?? 0)) ?></td>
                                    <td class="text-end text-red"><?= rpC((float)$row['potongan_lain']) ?></td>
                                    <td class="text-end" style="font-weight:700"><?= rpC((float)$row['total_gaji']) ?></td>
                                    <td class="text-center">
                                        <span class="badge-status <?= $row['status'] === 'dibayar' ? 'badge-dibayar' : 'badge-pending' ?>">
                                            <?= $row['status'] === 'dibayar' ? 'Dibayar' : 'Pending' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($laporanGaji)): ?>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end">TOTAL</td>
                                <td class="text-end"><?= rpC($tGajiPokok) ?></td>
                                <td class="text-end"><?= rpC($tTunjangan) ?></td>
                                <td class="text-end text-red"><?= rpC($tPotA) ?></td>
                                <td class="text-end text-red"><?= rpC($tPotP) ?></td>
                                <td class="text-end text-red"><?= rpC($tPotL) ?></td>
                                <td class="text-end"><?= rpC($tTotal) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>

            <?php else: /* absensi bulanan */
                $tHadir = array_sum(array_column($laporanAbsensi, 'hadir'));
                $tTerlambat = array_sum(array_column($laporanAbsensi, 'terlambat'));
                $tIzin  = array_sum(array_column($laporanAbsensi, 'izin'));
                $tSakit = array_sum(array_column($laporanAbsensi, 'sakit'));
                $tAlpha = array_sum(array_column($laporanAbsensi, 'alpha'));
                $tPot   = array_sum(array_column($laporanAbsensi, 'total_potongan'));
            ?>
                <div class="summary">
                    <div class="summary-card">
                        <div class="val green"><?= $tHadir ?></div>
                        <div class="lbl">Total Hadir</div>
                    </div>
                    <div class="summary-card">
                        <div class="val"><?= $tTerlambat ?></div>
                        <div class="lbl">Total Terlambat</div>
                    </div>
                    <div class="summary-card">
                        <div class="val warn"><?= $tIzin ?></div>
                        <div class="lbl">Total Izin</div>
                    </div>
                    <div class="summary-card">
                        <div class="val blue"><?= $tSakit ?></div>
                        <div class="lbl">Total Sakit</div>
                    </div>
                    <div class="summary-card">
                        <div class="val red"><?= $tAlpha ?></div>
                        <div class="lbl">Total Alpha</div>
                    </div>
                    <div class="summary-card">
                        <div class="val red"><?= rpC($tPot) ?></div>
                        <div class="lbl">Total Potongan</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Hadir</th>
                            <th>Terlambat</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpha</th>
                            <th>Total Hari</th>
                            <th>Potongan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporanAbsensi)): ?>
                            <tr>
                                <td colspan="10" class="text-center" style="padding:12px; color:#888;">Tidak ada data</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($laporanAbsensi as $i => $row): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                    <td class="text-center"><?= $row['hadir'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['terlambat'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['izin'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['sakit'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['alpha'] ?? 0 ?></td>
                                    <td class="text-center"><?= ($row['hadir'] ?? 0) + ($row['terlambat'] ?? 0) + ($row['izin'] ?? 0) + ($row['sakit'] ?? 0) + ($row['alpha'] ?? 0) ?></td>
                                    <td class="text-end <?= $row['total_potongan'] > 0 ? 'text-red' : '' ?>">
                                        <?= $row['total_potongan'] > 0 ? rpC((float)$row['total_potongan']) : '-' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($laporanAbsensi)): ?>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end">TOTAL</td>
                                <td class="text-center"><?= $tHadir ?></td>
                                <td class="text-center"><?= $tTerlambat ?></td>
                                <td class="text-center"><?= $tIzin ?></td>
                                <td class="text-center"><?= $tSakit ?></td>
                                <td class="text-center"><?= $tAlpha ?></td>
                                <td class="text-center"><?= $tHadir + $tTerlambat + $tIzin + $tSakit + $tAlpha ?></td>
                                <td class="text-end text-red"><?= rpC($tPot) ?></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            <?php endif; ?>

        <?php else: /* ─── MODE TAHUNAN ─── */ ?>
            <?php if ($jenis === 'gaji'): ?>
                <?php
                $tTotal = array_sum(array_column($laporanGajiTahunan, 'total_gaji'));
                ?>
                <div class="summary">
                    <div class="summary-card">
                        <div class="val blue"><?= count(array_unique(array_column($laporanGajiTahunan, 'user_id'))) ?></div>
                        <div class="lbl">Pegawai</div>
                    </div>
                    <div class="summary-card">
                        <div class="val blue"><?= count($laporanGajiTahunan) ?></div>
                        <div class="lbl">Total Entri</div>
                    </div>
                    <div class="summary-card">
                        <div class="val green"><?= rpC($tTotal) ?></div>
                        <div class="lbl">Total Gaji Setahun</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Periode</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Pot. Absensi</th>
                            <th>Pot. Pegawai</th>
                            <th>Pot. Lain</th>
                            <th>Total Gaji</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporanGajiTahunan)): ?>
                            <tr>
                                <td colspan="11" class="text-center" style="padding:12px; color:#888;">Tidak ada data</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($laporanGajiTahunan as $i => $row): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                    <td class="text-center"><?= bulanNama($row['periode']) ?></td>
                                    <td class="text-end"><?= rpC((float)$row['gaji_pokok']) ?></td>
                                    <td class="text-end text-green"><?= rpC((float)$row['tunjangan']) ?></td>
                                    <td class="text-end text-red"><?= rpC((float)$row['potongan_absensi']) ?></td>
                                    <td class="text-end text-red"><?= rpC((float)($row['potongan_pegawai'] ?? 0)) ?></td>
                                    <td class="text-end text-red"><?= rpC((float)$row['potongan_lain']) ?></td>
                                    <td class="text-end" style="font-weight:700"><?= rpC((float)$row['total_gaji']) ?></td>
                                    <td class="text-center">
                                        <span class="badge-status <?= $row['status'] === 'dibayar' ? 'badge-dibayar' : 'badge-pending' ?>">
                                            <?= $row['status'] === 'dibayar' ? 'Dibayar' : 'Pending' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($laporanGajiTahunan)): ?>
                        <tfoot>
                            <tr>
                                <td colspan="9" class="text-end">TOTAL SETAHUN</td>
                                <td class="text-end"><?= rpC($tTotal) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>

            <?php else: /* absensi tahunan */
                $rH = array_sum(array_column($rekapAbsensiTahunan, 'hadir'));
                $rT = array_sum(array_column($rekapAbsensiTahunan, 'terlambat'));
                $rI = array_sum(array_column($rekapAbsensiTahunan, 'izin'));
                $rS = array_sum(array_column($rekapAbsensiTahunan, 'sakit'));
                $rA = array_sum(array_column($rekapAbsensiTahunan, 'alpha'));
                $rP = array_sum(array_column($rekapAbsensiTahunan, 'total_potongan'));
            ?>
                <div class="summary">
                    <div class="summary-card">
                        <div class="val green"><?= $rH ?></div>
                        <div class="lbl">Total Hadir</div>
                    </div>
                    <div class="summary-card">
                        <div class="val"><?= $rT ?></div>
                        <div class="lbl">Total Terlambat</div>
                    </div>
                    <div class="summary-card">
                        <div class="val warn"><?= $rI ?></div>
                        <div class="lbl">Total Izin</div>
                    </div>
                    <div class="summary-card">
                        <div class="val blue"><?= $rS ?></div>
                        <div class="lbl">Total Sakit</div>
                    </div>
                    <div class="summary-card">
                        <div class="val red"><?= $rA ?></div>
                        <div class="lbl">Total Alpha</div>
                    </div>
                    <div class="summary-card">
                        <div class="val red"><?= rpC($rP) ?></div>
                        <div class="lbl">Total Potongan</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Hadir</th>
                            <th>Terlambat</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpha</th>
                            <th>Total Hari</th>
                            <th>Total Potongan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekapAbsensiTahunan)): ?>
                            <tr>
                                <td colspan="10" class="text-center" style="padding:12px; color:#888;">Tidak ada data</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rekapAbsensiTahunan as $i => $row): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td class="text-center"><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                    <td class="text-center"><?= $row['hadir'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['terlambat'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['izin'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['sakit'] ?? 0 ?></td>
                                    <td class="text-center"><?= $row['alpha'] ?? 0 ?></td>
                                    <td class="text-center"><?= ($row['hadir'] ?? 0) + ($row['terlambat'] ?? 0) + ($row['izin'] ?? 0) + ($row['sakit'] ?? 0) + ($row['alpha'] ?? 0) ?></td>
                                    <td class="text-end <?= $row['total_potongan'] > 0 ? 'text-red' : '' ?>">
                                        <?= $row['total_potongan'] > 0 ? rpC((float)$row['total_potongan']) : '-' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($rekapAbsensiTahunan)): ?>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end">TOTAL</td>
                                <td class="text-center"><?= $rH ?></td>
                                <td class="text-center"><?= $rT ?></td>
                                <td class="text-center"><?= $rI ?></td>
                                <td class="text-center"><?= $rS ?></td>
                                <td class="text-center"><?= $rA ?></td>
                                <td class="text-center"><?= $rH + $rT + $rI + $rS + $rA ?></td>
                                <td class="text-end text-red"><?= rpC($rP) ?></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            <?php endif; ?>
        <?php endif; ?>

        <!-- ── TANDA TANGAN ── -->
        <div class="ttd">
            <div class="ttd-box">
                <p class="ttd-place">Bungo, <?= date('d F Y') ?></p>
                <p>Mengetahui,</p>
                <p>Kepala Sekolah</p>
                <div class="ttd-space"></div>
                <div class="ttd-name">________________________</div>
                <p class="ttd-role">NIP. ________________________</p>
            </div>
            <?php if ($isPriv): /* Admin TU hanya ada pada cetak milik admin/kepala */ ?>
                <div class="ttd-box">
                    <p class="ttd-place">&nbsp;</p>
                    <p>Dibuat oleh,</p>
                    <p>Admin TU</p>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">________________________</div>
                    <p class="ttd-role">NIP. ________________________</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- ── FOOTER ── -->
        <div class="print-footer">
            Dicetak dari SIMPEG <?= htmlspecialchars($namaSekolah) ?> &nbsp;|&nbsp;
            <?= date('d/m/Y H:i') ?> &nbsp;|&nbsp;
            <?= htmlspecialchars($user['nama'] ?? '-') ?>
        </div>

    </div>

    <script>
        // Auto-trigger print dialog saat halaman dibuka di tab baru
        // (bisa dinonaktifkan jika tidak diinginkan)
        // window.onload = () => window.print();
    </script>
</body>

</html>