<?php

declare(strict_types=1);

namespace Infrastructure;

class DatabaseMigration
{
    private AppDbContext $db;

    public function __construct(AppDbContext $db)
    {
        $this->db = $db;
    }

    public function run(): void
    {
        $this->createMigrationTable();
        $migrations = $this->getPendingMigrations();

        foreach ($migrations as $name => $sql) {
            try {
                $this->db->beginTransaction();
                $this->db->getPdo()->exec($sql);
                $this->db->execute(
                    "INSERT INTO _migrations (name, executed_at) VALUES (?, NOW())",
                    [$name]
                );
                $this->db->commit();
            } catch (\Throwable $e) {
                $this->db->rollback();
                error_log("Migration failed [{$name}]: " . $e->getMessage());
            }
        }

        $this->seedDefaultData();
    }

    private function createMigrationTable(): void
    {
        $this->db->getPdo()->exec("
            CREATE TABLE IF NOT EXISTS `_migrations` (
                `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `name`        VARCHAR(255) NOT NULL UNIQUE,
                `executed_at` DATETIME NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    private function getExecutedMigrations(): array
    {
        $rows = $this->db->fetchAll("SELECT name FROM _migrations");
        return array_column($rows, 'name');
    }

    private function getPendingMigrations(): array
    {
        $executed = $this->getExecutedMigrations();
        $all      = $this->getAllMigrations();
        return array_filter($all, fn($k) => !in_array($k, $executed), ARRAY_FILTER_USE_KEY);
    }

    private function getAllMigrations(): array
    {
        return [
            '001_create_golongan' => "
                CREATE TABLE IF NOT EXISTS `golongan` (
                    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `kode_golongan` VARCHAR(10)  NOT NULL,
                    `nama_golongan` VARCHAR(100) NOT NULL,
                    `gaji_pokok`    DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `tunjangan`     DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `is_deleted`    TINYINT(1)   NOT NULL DEFAULT 0,
                    `created_at`    DATETIME,
                    `updated_at`    DATETIME,
                    `created_by`    INT UNSIGNED,
                    `updated_by`    INT UNSIGNED
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '002_create_jabatan' => "
                CREATE TABLE IF NOT EXISTS `jabatan` (
                    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `nama_jabatan`  VARCHAR(100) NOT NULL,
                    `jenis`         ENUM('guru','staff') NOT NULL DEFAULT 'guru',
                    `golongan_id`   INT UNSIGNED,
                    `keterangan`    TEXT,
                    `is_deleted`    TINYINT(1)   NOT NULL DEFAULT 0,
                    `created_at`    DATETIME,
                    `updated_at`    DATETIME,
                    `created_by`    INT UNSIGNED,
                    `updated_by`    INT UNSIGNED,
                    FOREIGN KEY (`golongan_id`) REFERENCES `golongan`(`id`) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '003_create_users' => "
                CREATE TABLE IF NOT EXISTS `users` (
                    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `nama`          VARCHAR(150) NOT NULL,
                    `username`      VARCHAR(60)  NOT NULL UNIQUE,
                    `password`      VARCHAR(255) NOT NULL,
                    `email`         VARCHAR(150),
                    `nip`           VARCHAR(30),
                    `no_telp`       VARCHAR(20),
                    `alamat`        TEXT,
                    `role`          ENUM('admin_tu','kepala_sekolah','guru','staff') NOT NULL,
                    `jabatan_id`    INT UNSIGNED,
                    `gaji_pokok`    DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `jenis_kelamin` ENUM('L','P') NOT NULL DEFAULT 'L',
                    `foto`          VARCHAR(255),
                    `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
                    `is_deleted`    TINYINT(1)   NOT NULL DEFAULT 0,
                    `created_at`    DATETIME,
                    `updated_at`    DATETIME,
                    `created_by`    INT UNSIGNED,
                    `updated_by`    INT UNSIGNED,
                    FOREIGN KEY (`jabatan_id`) REFERENCES `jabatan`(`id`) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '004_create_absensi' => "
                CREATE TABLE IF NOT EXISTS `absensi` (
                    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `user_id`       INT UNSIGNED NOT NULL,
                    `tanggal`       DATE         NOT NULL,
                    `jam_masuk`     TIME,
                    `jam_keluar`    TIME,
                    `status`        ENUM('hadir','terlambat','izin','sakit','alpha') NOT NULL DEFAULT 'hadir',
                    `keterangan`    TEXT,
                    `potongan_gaji` DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `is_deleted`    TINYINT(1)   NOT NULL DEFAULT 0,
                    `created_at`    DATETIME,
                    `updated_at`    DATETIME,
                    `created_by`    INT UNSIGNED,
                    `updated_by`    INT UNSIGNED,
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
                    UNIQUE KEY `unique_absensi` (`user_id`, `tanggal`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '005_create_penggajian' => "
                CREATE TABLE IF NOT EXISTS `penggajian` (
                    `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `user_id`        INT UNSIGNED NOT NULL,
                    `periode`        VARCHAR(7)   NOT NULL,
                    `gaji_pokok`     DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `tunjangan`      DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `potongan_absensi` DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `potongan_lain`  DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `total_gaji`     DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `status`         ENUM('pending','dibayar') NOT NULL DEFAULT 'pending',
                    `keterangan`     TEXT,
                    `tanggal_bayar`  DATE,
                    `is_deleted`     TINYINT(1)   NOT NULL DEFAULT 0,
                    `created_at`     DATETIME,
                    `updated_at`     DATETIME,
                    `created_by`     INT UNSIGNED,
                    `updated_by`     INT UNSIGNED,
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
                    UNIQUE KEY `unique_penggajian` (`user_id`, `periode`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '006_add_terlambat_status_absensi' => "
                ALTER TABLE `absensi`
                MODIFY COLUMN `status` ENUM('hadir','terlambat','izin','sakit','alpha') NOT NULL DEFAULT 'hadir'
            ",
            '007_create_jenis_tunjangan' => "
                CREATE TABLE IF NOT EXISTS `jenis_tunjangan` (
                    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `kode`        VARCHAR(50) NOT NULL UNIQUE,
                    `nama`        VARCHAR(150) NOT NULL,
                    `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
                    `created_at`  DATETIME,
                    `updated_at`  DATETIME,
                    `created_by`  INT UNSIGNED,
                    `updated_by`  INT UNSIGNED
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '008_create_pegawai_tunjangan' => "
                CREATE TABLE IF NOT EXISTS `pegawai_tunjangan` (
                    `id`                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `user_id`              INT UNSIGNED NOT NULL,
                    `jenis_tunjangan_id`   INT UNSIGNED NOT NULL,
                    `nominal`              DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `keterangan`           TEXT,
                    `is_deleted`           TINYINT(1) NOT NULL DEFAULT 0,
                    `created_at`           DATETIME,
                    `updated_at`           DATETIME,
                    `created_by`           INT UNSIGNED,
                    `updated_by`           INT UNSIGNED,
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
                    FOREIGN KEY (`jenis_tunjangan_id`) REFERENCES `jenis_tunjangan`(`id`) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '009_create_jenis_potongan' => "
                CREATE TABLE IF NOT EXISTS `jenis_potongan` (
                    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `kode`        VARCHAR(50) NOT NULL UNIQUE,
                    `nama`        VARCHAR(150) NOT NULL,
                    `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
                    `created_at`  DATETIME,
                    `updated_at`  DATETIME,
                    `created_by`  INT UNSIGNED,
                    `updated_by`  INT UNSIGNED
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '010_create_pegawai_potongan' => "
                CREATE TABLE IF NOT EXISTS `pegawai_potongan` (
                    `id`                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `user_id`              INT UNSIGNED NOT NULL,
                    `jenis_potongan_id`    INT UNSIGNED NOT NULL,
                    `nominal`              DECIMAL(15,2) NOT NULL DEFAULT 0,
                    `keterangan`           TEXT,
                    `is_deleted`           TINYINT(1) NOT NULL DEFAULT 0,
                    `created_at`           DATETIME,
                    `updated_at`           DATETIME,
                    `created_by`           INT UNSIGNED,
                    `updated_by`           INT UNSIGNED,
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
                    FOREIGN KEY (`jenis_potongan_id`) REFERENCES `jenis_potongan`(`id`) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '011_create_pegawai_riwayat_pendidikan' => "
                CREATE TABLE IF NOT EXISTS `pegawai_riwayat_pendidikan` (
                    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `user_id`           INT UNSIGNED NOT NULL,
                    `jenjang`           VARCHAR(100),
                    `nama_institusi`    VARCHAR(255),
                    `jurusan`           VARCHAR(255),
                    `tahun_lulus`       YEAR,
                    `keterangan`        TEXT,
                    `created_at`        DATETIME,
                    `updated_at`        DATETIME,
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '012_create_pegawai_riwayat_jabatan' => "
                CREATE TABLE IF NOT EXISTS `pegawai_riwayat_jabatan` (
                    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `user_id`         INT UNSIGNED NOT NULL,
                    `jabatan_id`      INT UNSIGNED,
                    `golongan_id`     INT UNSIGNED,
                    `tanggal_mulai`   DATE,
                    `tanggal_selesai` DATE,
                    `keterangan`      TEXT,
                    `created_at`      DATETIME,
                    `updated_at`      DATETIME,
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
                    FOREIGN KEY (`jabatan_id`) REFERENCES `jabatan`(`id`) ON DELETE SET NULL,
                    FOREIGN KEY (`golongan_id`) REFERENCES `golongan`(`id`) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '013_create_pegawai_riwayat_golongan' => "
                CREATE TABLE IF NOT EXISTS `pegawai_riwayat_golongan` (
                    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `user_id`         INT UNSIGNED NOT NULL,
                    `golongan_id`     INT UNSIGNED NOT NULL,
                    `tanggal_mulai`   DATE,
                    `tanggal_selesai` DATE,
                    `keterangan`      TEXT,
                    `created_at`      DATETIME,
                    `updated_at`      DATETIME,
                    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
                    FOREIGN KEY (`golongan_id`) REFERENCES `golongan`(`id`) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ",

            '014_add_users_family_columns' => "
                ALTER TABLE `users`
                ADD COLUMN IF NOT EXISTS `status_pernikahan` ENUM('belum','kawin','cerai') DEFAULT 'belum',
                ADD COLUMN IF NOT EXISTS `jumlah_anak` INT UNSIGNED DEFAULT 0
            ",

            '015_add_created_by_to_jenis_potongan_tables' => "
                ALTER TABLE `jenis_tunjangan`
                ADD COLUMN IF NOT EXISTS `created_by` INT UNSIGNED,
                ADD COLUMN IF NOT EXISTS `updated_by` INT UNSIGNED;
                ALTER TABLE `pegawai_tunjangan`
                ADD COLUMN IF NOT EXISTS `created_by` INT UNSIGNED,
                ADD COLUMN IF NOT EXISTS `updated_by` INT UNSIGNED;
                ALTER TABLE `jenis_potongan`
                ADD COLUMN IF NOT EXISTS `created_by` INT UNSIGNED,
                ADD COLUMN IF NOT EXISTS `updated_by` INT UNSIGNED;
                ALTER TABLE `pegawai_potongan`
                ADD COLUMN IF NOT EXISTS `created_by` INT UNSIGNED,
                ADD COLUMN IF NOT EXISTS `updated_by` INT UNSIGNED;
            ",
            '016_add_potongan_pegawai_to_penggajian' => "
                ALTER TABLE `penggajian`
                ADD COLUMN IF NOT EXISTS `potongan_pegawai` DECIMAL(15,2) NOT NULL DEFAULT 0;
            ",
        ];
    }

    private function seedDefaultData(): void
    {
        // Check if admin exists
        $admin = $this->db->fetchOne("SELECT id FROM users WHERE username = 'admin' LIMIT 1");
        if ($admin) return;

        // Seed golongan
        $golongans = [
            ['IV/a', 'Pembina',             4500000, 1500000],
            ['III/d', 'Penata Tk. I',       3800000, 1200000],
            ['III/c', 'Penata',             3500000, 1100000],
            ['III/b', 'Penata Muda Tk. I',  3200000, 1000000],
            ['III/a', 'Penata Muda',        2900000,  900000],
            ['II/d',  'Pengatur Tk. I',     2600000,  800000],
            ['II/c',  'Pengatur',           2400000,  700000],
            ['II/a',  'Pengatur Muda',      2200000,  600000],
        ];

        foreach ($golongans as [$kode, $nama, $gaji, $tunjangan]) {
            $this->db->execute(
                "INSERT IGNORE INTO golongan (kode_golongan, nama_golongan, gaji_pokok, tunjangan, created_at, updated_at) VALUES (?,?,?,?,NOW(),NOW())",
                [$kode, $nama, $gaji, $tunjangan]
            );
        }

        // Seed jabatan
        $golIVa  = $this->db->fetchOne("SELECT id FROM golongan WHERE kode_golongan='IV/a'");
        $golIIIb = $this->db->fetchOne("SELECT id FROM golongan WHERE kode_golongan='III/b'");
        $golIIa  = $this->db->fetchOne("SELECT id FROM golongan WHERE kode_golongan='II/a'");

        $jabatans = [
            ['Kepala Sekolah',      'staff', $golIVa['id']  ?? null],
            ['Guru Matematika',     'guru',  $golIIIb['id'] ?? null],
            ['Guru Bahasa Indonesia', 'guru', $golIIIb['id'] ?? null],
            ['Guru Bahasa Inggris', 'guru',  $golIIIb['id'] ?? null],
            ['Guru IPA',            'guru',  $golIIIb['id'] ?? null],
            ['Guru IPS',            'guru',  $golIIIb['id'] ?? null],
            ['Guru PKN',            'guru',  $golIIIb['id'] ?? null],
            ['Guru Agama',          'guru',  $golIIIb['id'] ?? null],
            ['Guru Olahraga',       'guru',  $golIIIb['id'] ?? null],
            ['Guru BK',             'guru',  $golIIIb['id'] ?? null],
            ['Staff TU',            'staff', $golIIa['id']  ?? null],
            ['Bendahara',           'staff', $golIIa['id']  ?? null],
            ['Petugas Perpustakaan', 'staff', $golIIa['id']  ?? null],
            ['Admin TU',            'staff', $golIIIb['id'] ?? null],
        ];

        $jabatanIds = [];
        foreach ($jabatans as [$nama, $jenis, $golId]) {
            $this->db->execute(
                "INSERT IGNORE INTO jabatan (nama_jabatan, jenis, golongan_id, created_at, updated_at) VALUES (?,?,?,NOW(),NOW())",
                [$nama, $jenis, $golId]
            );
            $row = $this->db->fetchOne("SELECT id FROM jabatan WHERE nama_jabatan=? LIMIT 1", [$nama]);
            $jabatanIds[$nama] = $row['id'] ?? null;
        }

        // Seed default users
        $adminPass = password_hash('admin123', PASSWORD_BCRYPT);
        $kepalaPass = password_hash('kepala123', PASSWORD_BCRYPT);

        $this->db->execute(
            "INSERT IGNORE INTO users (nama, username, password, email, nip, role, jabatan_id, gaji_pokok, jenis_kelamin, is_active, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,?,1,NOW(),NOW())",
            ['Administrator TU', 'admin', $adminPass, 'admin@sman7bungo.sch.id', '198001012005011001', 'admin_tu', $jabatanIds['Admin TU'] ?? null, 3200000, 'L']
        );

        $this->db->execute(
            "INSERT IGNORE INTO users (nama, username, password, email, nip, role, jabatan_id, gaji_pokok, jenis_kelamin, is_active, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,?,1,NOW(),NOW())",
            ['Drs. H. Ahmad Fauzi', 'kepala', $kepalaPass, 'kepsek@sman7bungo.sch.id', '196805151990031002', 'kepala_sekolah', $jabatanIds['Kepala Sekolah'] ?? null, 4500000, 'L']
        );

        // Sample guru
        $guruPass = password_hash('guru123', PASSWORD_BCRYPT);
        $this->db->execute(
            "INSERT IGNORE INTO users (nama, username, password, email, nip, role, jabatan_id, gaji_pokok, jenis_kelamin, is_active, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,?,1,NOW(),NOW())",
            ['Siti Rahmah, S.Pd', 'guru1', $guruPass, 'siti@sman7bungo.sch.id', '197203142000122001', 'guru', $jabatanIds['Guru Matematika'] ?? null, 3200000, 'P']
        );

        $this->db->execute(
            "INSERT IGNORE INTO users (nama, username, password, email, nip, role, jabatan_id, gaji_pokok, jenis_kelamin, is_active, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,?,1,NOW(),NOW())",
            ['Budi Santoso, S.Pd', 'guru2', $guruPass, 'budi@sman7bungo.sch.id', '197510202003121003', 'guru', $jabatanIds['Guru Bahasa Indonesia'] ?? null, 3200000, 'L']
        );

        $staffPass = password_hash('staff123', PASSWORD_BCRYPT);
        $this->db->execute(
            "INSERT IGNORE INTO users (nama, username, password, email, nip, role, jabatan_id, gaji_pokok, jenis_kelamin, is_active, created_at, updated_at)
             VALUES (?,?,?,?,?,?,?,?,?,1,NOW(),NOW())",
            ['Dewi Lestari', 'staff1', $staffPass, 'dewi@sman7bungo.sch.id', '198504172010012005', 'staff', $jabatanIds['Staff TU'] ?? null, 2200000, 'P']
        );
    }
}
