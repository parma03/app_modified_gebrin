<?php

declare(strict_types=1);

namespace WebApi\Transaction\Laporan;

use Application\Transaction\Laporan\Queries\GetLaporanQuery;

class LaporanController
{
    public function __construct(
        private GetLaporanQuery $getLaporan,
    ) {}

    // ──────────────────────────────────────────────
    //  INDEX – tampilkan laporan (admin/kepala = semua, pegawai = diri sendiri)
    // ──────────────────────────────────────────────

    public function index(): void
    {
        $this->requireAuth();

        $user      = $_SESSION['user'];
        $isPriv    = $this->isPrivileged();
        $userId    = $isPriv ? null : (int) $user['id'];  // null = semua data

        $mode    = $_GET['mode']    ?? 'bulanan';          // bulanan | tahunan
        $jenis   = $_GET['jenis']   ?? 'gaji';             // gaji | absensi
        $periode = $_GET['periode'] ?? date('Y-m');
        $tahun   = $_GET['tahun']   ?? date('Y');

        $laporanGaji          = [];
        $laporanAbsensi       = [];
        $laporanGajiTahunan   = [];
        $rekapAbsensiTahunan  = [];
        $absensiTahunanDetail = [];

        if ($mode === 'tahunan') {
            if ($jenis === 'gaji') {
                $laporanGajiTahunan = $this->getLaporan->getLaporanGajiTahunan($tahun, $userId);
            } else {
                $rekapAbsensiTahunan  = $this->getLaporan->getRekapAbsensiTahunan($tahun, $userId);
                $absensiTahunanDetail = $this->getLaporan->getLaporanAbsensiTahunan($tahun, $userId);
            }
        } else {
            $laporanGaji    = $this->getLaporan->getLaporanGaji($periode, $userId);
            $laporanAbsensi = $this->getLaporan->getLaporanAbsensi($periode, $userId);
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require BASE_PATH . '/08Bsui/transaction/laporan/index.php';
    }

    // ──────────────────────────────────────────────
    //  CETAK – halaman print-friendly
    // ──────────────────────────────────────────────

    public function cetak(): void
    {
        $this->requireAuth();

        $user   = $_SESSION['user'];
        $isPriv = $this->isPrivileged();
        $userId = $isPriv ? null : (int) $user['id'];

        $mode    = $_GET['mode']    ?? 'bulanan';
        $jenis   = $_GET['jenis']   ?? 'gaji';
        $periode = $_GET['periode'] ?? date('Y-m');
        $tahun   = $_GET['tahun']   ?? date('Y');

        $laporanGaji          = [];
        $laporanAbsensi       = [];
        $laporanGajiTahunan   = [];
        $rekapAbsensiTahunan  = [];
        $absensiTahunanDetail = [];

        if ($mode === 'tahunan') {
            if ($jenis === 'gaji') {
                $laporanGajiTahunan = $this->getLaporan->getLaporanGajiTahunan($tahun, $userId);
            } else {
                $rekapAbsensiTahunan  = $this->getLaporan->getRekapAbsensiTahunan($tahun, $userId);
                $absensiTahunanDetail = $this->getLaporan->getLaporanAbsensiTahunan($tahun, $userId);
            }
        } else {
            $laporanGaji    = $this->getLaporan->getLaporanGaji($periode, $userId);
            $laporanAbsensi = $this->getLaporan->getLaporanAbsensi($periode, $userId);
        }

        require BASE_PATH . '/08Bsui/transaction/laporan/cetak.php';
    }

    // ──────────────────────────────────────────────
    //  EXPORT CSV
    // ──────────────────────────────────────────────

    public function export(): void
    {
        $this->requireAuth();

        $user   = $_SESSION['user'];
        $isPriv = $this->isPrivileged();
        $userId = $isPriv ? null : (int) $user['id'];

        $mode    = $_GET['mode']    ?? 'bulanan';
        $jenis   = $_GET['jenis']   ?? 'gaji';
        $periode = $_GET['periode'] ?? date('Y-m');
        $tahun   = $_GET['tahun']   ?? date('Y');

        if ($mode === 'tahunan') {
            if ($jenis === 'gaji') {
                $data  = $this->getLaporan->getLaporanGajiTahunan($tahun, $userId);
                $label = "laporan_gaji_tahunan_{$tahun}";
                $this->exportGajiTahunanCsv($data, $tahun, $label);
            } else {
                $data  = $this->getLaporan->getRekapAbsensiTahunan($tahun, $userId);
                $label = "laporan_absensi_tahunan_{$tahun}";
                $this->exportAbsensiTahunanCsv($data, $tahun, $label);
            }
        } else {
            if ($jenis === 'absensi') {
                $data = $this->getLaporan->getLaporanAbsensi($periode, $userId);
                $this->exportAbsensiCsv($data, $periode);
            } else {
                $data = $this->getLaporan->getLaporanGaji($periode, $userId);
                $this->exportGajiCsv($data, $periode);
            }
        }
    }

    // ──────────────────────────────────────────────
    //  HELPERS EXPORT CSV
    // ──────────────────────────────────────────────

    private function exportGajiCsv(array $data, string $periode): void
    {
        $filename = "laporan_gaji_{$periode}.csv";
        $this->setCsvHeaders($filename);
        $out = fopen('php://output', 'w');
        $this->writeBom($out);
        fputcsv($out, [
            'No',
            'Nama',
            'NIP',
            'Jabatan',
            'Golongan',
            'Gaji Pokok',
            'Tunjangan',
            'Pot. Absensi',
            'Pot. Pegawai',
            'Pot. Lain',
            'Total Gaji',
            'Status'
        ]);
        foreach ($data as $i => $row) {
            fputcsv($out, [
                $i + 1,
                $row['nama'],
                $row['nip']          ?? '-',
                $row['nama_jabatan'] ?? '-',
                $row['kode_golongan'] ?? '-',
                $row['gaji_pokok'],
                $row['tunjangan'],
                $row['potongan_absensi'],
                $row['potongan_pegawai'] ?? 0,
                $row['potongan_lain'],
                $row['total_gaji'],
                $row['status'] === 'dibayar' ? 'Dibayar' : 'Pending',
            ]);
        }
        fclose($out);
        exit;
    }

    private function exportAbsensiCsv(array $data, string $periode): void
    {
        $filename = "laporan_absensi_{$periode}.csv";
        $this->setCsvHeaders($filename);
        $out = fopen('php://output', 'w');
        $this->writeBom($out);
        fputcsv($out, ['No', 'Nama', 'NIP', 'Jabatan', 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha', 'Total Hari', 'Total Potongan']);
        foreach ($data as $i => $row) {
            fputcsv($out, [
                $i + 1,
                $row['nama'],
                $row['nip']          ?? '-',
                $row['nama_jabatan'] ?? '-',
                $row['hadir'],
                $row['terlambat'] ?? 0,
                $row['izin'],
                $row['sakit'],
                $row['alpha'],
                ($row['hadir'] ?? 0) + ($row['terlambat'] ?? 0) + ($row['izin'] ?? 0) + ($row['sakit'] ?? 0) + ($row['alpha'] ?? 0),
                $row['total_potongan'],
            ]);
        }
        fclose($out);
        exit;
    }

    private function exportGajiTahunanCsv(array $data, string $tahun, string $label): void
    {
        $this->setCsvHeaders("{$label}.csv");
        $out = fopen('php://output', 'w');
        $this->writeBom($out);
        fputcsv($out, [
            'No',
            'Nama',
            'NIP',
            'Jabatan',
            'Golongan',
            'Periode',
            'Gaji Pokok',
            'Tunjangan',
            'Pot. Absensi',
            'Pot. Pegawai',
            'Pot. Lain',
            'Total Gaji',
            'Status'
        ]);
        foreach ($data as $i => $row) {
            fputcsv($out, [
                $i + 1,
                $row['nama'],
                $row['nip']           ?? '-',
                $row['nama_jabatan']  ?? '-',
                $row['kode_golongan'] ?? '-',
                $row['periode'],
                $row['gaji_pokok'],
                $row['tunjangan'],
                $row['potongan_absensi'],
                $row['potongan_pegawai'] ?? 0,
                $row['potongan_lain'],
                $row['total_gaji'],
                $row['status'] === 'dibayar' ? 'Dibayar' : 'Pending',
            ]);
        }
        fclose($out);
        exit;
    }

    private function exportAbsensiTahunanCsv(array $data, string $tahun, string $label): void
    {
        $this->setCsvHeaders("{$label}.csv");
        $out = fopen('php://output', 'w');
        $this->writeBom($out);
        fputcsv($out, ['No', 'Nama', 'NIP', 'Jabatan', 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha', 'Total Hari', 'Total Potongan']);
        foreach ($data as $i => $row) {
            fputcsv($out, [
                $i + 1,
                $row['nama'],
                $row['nip']          ?? '-',
                $row['nama_jabatan'] ?? '-',
                $row['hadir'],
                $row['terlambat'] ?? 0,
                $row['izin'],
                $row['sakit'],
                $row['alpha'],
                ($row['hadir'] ?? 0) + ($row['terlambat'] ?? 0) + ($row['izin'] ?? 0) + ($row['sakit'] ?? 0) + ($row['alpha'] ?? 0),
                $row['total_potongan'],
            ]);
        }
        fclose($out);
        exit;
    }

    // ──────────────────────────────────────────────
    //  AUTH HELPERS
    // ──────────────────────────────────────────────

    /** Wajib login */
    private function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/login');
            exit;
        }
    }

    /** Apakah user memiliki hak akses penuh (admin_tu | kepala_sekolah)? */
    private function isPrivileged(): bool
    {
        $role = $_SESSION['user']['role'] ?? '';
        return in_array($role, ['admin_tu', 'kepala_sekolah'], true);
    }

    private function setCsvHeaders(string $filename): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
    }

    /** @param resource $handle */
    private function writeBom($handle): void
    {
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
    }
}
