<?php

declare(strict_types=1);

namespace Client\Transaction\Laporan;

use Infrastructure\AppDbContext;

class LaporanService
{
    public function __construct(private AppDbContext $db) {}

    // ──────────────────────────────────────────────
    //  LAPORAN GAJI
    // ──────────────────────────────────────────────

    /** Laporan gaji per-bulan (periode = 'YYYY-MM').
     *  Jika $userId di-set, hanya ambil data user tersebut (untuk pegawai biasa).
     */
    public function getLaporanGaji(string $periode, ?int $userId = null): array
    {
        $where = 'p.is_deleted=0 AND p.periode=?';
        $params = [$periode];

        if ($userId !== null) {
            $where   .= ' AND p.user_id=?';
            $params[] = $userId;
        }

        return $this->db->fetchAll(
            "SELECT p.*, u.nama, u.nip, u.role,
                    j.nama_jabatan, g.kode_golongan, g.nama_golongan
             FROM penggajian p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN jabatan j ON u.jabatan_id = j.id
             LEFT JOIN golongan g ON j.golongan_id = g.id
             WHERE {$where}
             ORDER BY u.nama ASC",
            $params
        );
    }

    /** Laporan gaji per-tahun (tahun = 'YYYY').
     *  Jika $userId di-set, hanya ambil data user tersebut.
     */
    public function getLaporanGajiTahunan(string $tahun, ?int $userId = null): array
    {
        $where   = "p.is_deleted=0 AND p.periode LIKE ?";
        $params  = [$tahun . '-%'];

        if ($userId !== null) {
            $where   .= ' AND p.user_id=?';
            $params[] = $userId;
        }

        return $this->db->fetchAll(
            "SELECT p.*, u.nama, u.nip, u.role,
                    j.nama_jabatan, g.kode_golongan, g.nama_golongan
             FROM penggajian p
             JOIN users u ON p.user_id = u.id
             LEFT JOIN jabatan j ON u.jabatan_id = j.id
             LEFT JOIN golongan g ON j.golongan_id = g.id
             WHERE {$where}
             ORDER BY u.nama ASC, p.periode ASC",
            $params
        );
    }

    // ──────────────────────────────────────────────
    //  LAPORAN ABSENSI
    // ──────────────────────────────────────────────

    /** Laporan absensi per-bulan (periode = 'YYYY-MM').
     *  Jika $userId di-set, hanya ambil data user tersebut.
     */
    public function getLaporanAbsensi(string $periode, ?int $userId = null): array
    {
        $userWhere = "u.is_deleted=0 AND u.role IN ('guru','staff')";
        $params    = [$periode];

        if ($userId !== null) {
            $userWhere .= ' AND u.id=?';
            $params[]   = $userId;
        }

        return $this->db->fetchAll(
            "SELECT u.id, u.nama, u.nip, u.role, j.nama_jabatan,
                SUM(CASE WHEN a.status='hadir' THEN 1 ELSE 0 END) AS hadir,
                SUM(CASE WHEN a.status='terlambat' THEN 1 ELSE 0 END) AS terlambat,
                SUM(CASE WHEN a.status='izin'  THEN 1 ELSE 0 END) AS izin,
                SUM(CASE WHEN a.status='sakit' THEN 1 ELSE 0 END) AS sakit,
                SUM(CASE WHEN a.status='alpha' THEN 1 ELSE 0 END) AS alpha,
                COUNT(a.id)                                        AS total_hari,
                COALESCE(SUM(a.potongan_gaji), 0)                 AS total_potongan
             FROM users u
             LEFT JOIN absensi a
                    ON u.id = a.user_id
                   AND DATE_FORMAT(a.tanggal,'%Y-%m') = ?
                   AND a.is_deleted = 0
             LEFT JOIN jabatan j ON u.jabatan_id = j.id
             WHERE {$userWhere}
             GROUP BY u.id, u.nama, u.nip, u.role, j.nama_jabatan
             ORDER BY u.nama",
            $params
        );
    }

    /** Laporan absensi per-tahun (tahun = 'YYYY').
     *  Jika $userId di-set, hanya ambil data user tersebut.
     *  Hasil dikelompokkan per user + per bulan.
     */
    public function getLaporanAbsensiTahunan(string $tahun, ?int $userId = null): array
    {
        $userWhere = "u.is_deleted=0 AND u.role IN ('guru','staff')";
        $params    = [$tahun];

        if ($userId !== null) {
            $userWhere .= ' AND u.id=?';
            $params[]   = $userId;
        }

        return $this->db->fetchAll(
            "SELECT u.id, u.nama, u.nip, u.role, j.nama_jabatan,
                DATE_FORMAT(a.tanggal,'%Y-%m')                    AS bulan,
                SUM(CASE WHEN a.status='hadir' THEN 1 ELSE 0 END) AS hadir,
                SUM(CASE WHEN a.status='terlambat' THEN 1 ELSE 0 END) AS terlambat,
                SUM(CASE WHEN a.status='izin'  THEN 1 ELSE 0 END) AS izin,
                SUM(CASE WHEN a.status='sakit' THEN 1 ELSE 0 END) AS sakit,
                SUM(CASE WHEN a.status='alpha' THEN 1 ELSE 0 END) AS alpha,
                COUNT(a.id)                                        AS total_hari,
                COALESCE(SUM(a.potongan_gaji), 0)                 AS total_potongan
             FROM users u
             JOIN absensi a
                    ON u.id = a.user_id
                   AND YEAR(a.tanggal) = ?
                   AND a.is_deleted = 0
             LEFT JOIN jabatan j ON u.jabatan_id = j.id
             WHERE {$userWhere}
             GROUP BY u.id, u.nama, u.nip, u.role, j.nama_jabatan,
                      DATE_FORMAT(a.tanggal,'%Y-%m')
             ORDER BY u.nama, bulan",
            $params
        );
    }

    /** Rekap absensi tahunan (per-user, total setahun) */
    public function getRekapAbsensiTahunan(string $tahun, ?int $userId = null): array
    {
        $userWhere = "u.is_deleted=0 AND u.role IN ('guru','staff')";
        $params    = [$tahun];

        if ($userId !== null) {
            $userWhere .= ' AND u.id=?';
            $params[]   = $userId;
        }

        return $this->db->fetchAll(
            "SELECT u.id, u.nama, u.nip, u.role, j.nama_jabatan,
                SUM(CASE WHEN a.status='hadir' THEN 1 ELSE 0 END) AS hadir,
                SUM(CASE WHEN a.status='terlambat' THEN 1 ELSE 0 END) AS terlambat,
                SUM(CASE WHEN a.status='izin'  THEN 1 ELSE 0 END) AS izin,
                SUM(CASE WHEN a.status='sakit' THEN 1 ELSE 0 END) AS sakit,
                SUM(CASE WHEN a.status='alpha' THEN 1 ELSE 0 END) AS alpha,
                COUNT(a.id)                                        AS total_hari,
                COALESCE(SUM(a.potongan_gaji), 0)                 AS total_potongan
             FROM users u
             JOIN absensi a
                    ON u.id = a.user_id
                   AND YEAR(a.tanggal) = ?
                   AND a.is_deleted = 0
             LEFT JOIN jabatan j ON u.jabatan_id = j.id
             WHERE {$userWhere}
             GROUP BY u.id, u.nama, u.nip, u.role, j.nama_jabatan
             ORDER BY u.nama",
            $params
        );
    }

    // ──────────────────────────────────────────────
    //  DASHBOARD
    // ──────────────────────────────────────────────

    public function getSummaryDashboard(): array
    {
        $totalPegawai = $this->db->fetchOne(
            "SELECT COUNT(*) AS cnt FROM users WHERE is_deleted=0 AND is_active=1 AND role IN ('guru','staff')"
        )['cnt'] ?? 0;

        $totalGuru = $this->db->fetchOne(
            "SELECT COUNT(*) AS cnt FROM users WHERE is_deleted=0 AND is_active=1 AND role='guru'"
        )['cnt'] ?? 0;

        $totalStaff = $this->db->fetchOne(
            "SELECT COUNT(*) AS cnt FROM users WHERE is_deleted=0 AND is_active=1 AND role='staff'"
        )['cnt'] ?? 0;

        $periode = date('Y-m');

        $totalGajiBulanIni = $this->db->fetchOne(
            "SELECT COALESCE(SUM(total_gaji),0) AS total FROM penggajian WHERE is_deleted=0 AND periode=?",
            [$periode]
        )['total'] ?? 0;

        $absensiHariIni = $this->db->fetchOne(
            "SELECT COUNT(*) AS cnt FROM absensi WHERE is_deleted=0 AND tanggal=CURDATE()"
        )['cnt'] ?? 0;

        $penggajianPending = $this->db->fetchOne(
            "SELECT COUNT(*) AS cnt FROM penggajian WHERE is_deleted=0 AND status='pending' AND periode=?",
            [$periode]
        )['cnt'] ?? 0;

        return compact(
            'totalPegawai', 'totalGuru', 'totalStaff',
            'totalGajiBulanIni', 'absensiHariIni', 'penggajianPending', 'periode'
        );
    }
}
