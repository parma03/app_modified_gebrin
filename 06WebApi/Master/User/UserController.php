<?php

declare(strict_types=1);

namespace WebApi\Master\User;

use Application\Master\User\Commands\Create\CreateUserCommand;
use Application\Master\User\Commands\Update\UpdateUserCommand;
use Application\Master\User\Commands\Delete\DeleteUserCommand;
use Application\Master\User\Queries\GetUserByIdQuery;
use Application\Master\User\Queries\GetUserByListQuery;
use Application\Master\Golongan\Queries\GetGolonganByListQuery;
use Application\Master\Jabatan\Queries\GetJabatanByListQuery;
use Shared\Master\User\Commands\Create\CreateUserRequest;
use Shared\Master\User\Commands\Update\UpdateUserRequest;
use Shared\Master\User\Commands\Delete\DeleteUserRequest;
use Shared\Master\User\Queries\GetById\GetUserByIdRequest;
use Shared\Master\User\Queries\GetByList\GetUserByListRequest;
use Shared\Master\Jabatan\Queries\GetByList\GetJabatanByListRequest;
use Shared\Master\Golongan\Queries\GetByList\GetGolonganByListRequest;

class UserController
{
    public function __construct(
        private CreateUserCommand      $createCmd,
        private UpdateUserCommand      $updateCmd,
        private DeleteUserCommand      $deleteCmd,
        private GetUserByIdQuery       $getById,
        private GetUserByListQuery     $getList,
        private GetJabatanByListQuery  $getJabatanList,
        private GetGolonganByListQuery $getGolonganList,
    ) {}
    public function index(): void
    {
        $this->requireAdmin();
        $search  = trim($_GET['search'] ?? '');
        $role    = $_GET['role'] ?? '';
        $list    = $this->getList->execute(new GetUserByListRequest($search, $role))->data;
        $jabatan = $this->getJabatanList->execute(new GetJabatanByListRequest())->data;
        $golongan = $this->getGolonganList->execute(new GetGolonganByListRequest())->data;
        $flash   = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require BASE_PATH . '/08Bsui/master/user/index.php';
    }
    public function create(): void
    {
        $this->requireAdmin();
        $req = new CreateUserRequest(
            nama: trim($_POST['nama'] ?? ''),
            username: trim($_POST['username'] ?? ''),
            password: $_POST['password'] ?? 'pegawai123',
            email: trim($_POST['email'] ?? ''),
            nip: trim($_POST['nip'] ?? ''),
            noTelp: trim($_POST['no_telp'] ?? ''),
            alamat: trim($_POST['alamat'] ?? ''),
            role: $_POST['role'] ?? 'guru',
            jabatanId: $_POST['jabatan_id'] ? (int)$_POST['jabatan_id'] : null,
            gajiPokok: (float)($_POST['gaji_pokok'] ?? 0),
            jenisKelamin: $_POST['jenis_kelamin'] ?? 'L',
            isActive: true,
            userId: (int)$_SESSION['user']['id'],
        );
        $res = $this->createCmd->execute($req);
        if ($res->success && $res->id) {
            $this->saveRiwayatPendidikan($res->id, $_POST);
            $this->initRiwayatJabatanGolongan($res->id, $req->jabatanId);
        }
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/user');
    }
    public function update(): void
    {
        $this->requireAdmin();
        $current = $this->getById->execute(new GetUserByIdRequest((int)($_POST['id'] ?? 0)))->data;
        $req = new UpdateUserRequest(
            id: (int)($_POST['id'] ?? 0),
            nama: trim($_POST['nama'] ?? ''),
            email: trim($_POST['email'] ?? ''),
            nip: trim($_POST['nip'] ?? ''),
            noTelp: trim($_POST['no_telp'] ?? ''),
            alamat: trim($_POST['alamat'] ?? ''),
            role: $_POST['role'] ?? 'guru',
            jabatanId: $_POST['jabatan_id'] ? (int)$_POST['jabatan_id'] : null,
            gajiPokok: (float)($_POST['gaji_pokok'] ?? 0),
            jenisKelamin: $_POST['jenis_kelamin'] ?? 'L',
            isActive: isset($_POST['is_active']),
            password: $_POST['password_baru'] ?? '',
            userId: (int)$_SESSION['user']['id'],
        );
        $res = $this->updateCmd->execute($req);
        if ($res->success) {
            $this->saveRiwayatPendidikan($req->id, $_POST);
            $this->appendRiwayatIfJabatanChanged($req->id, $current?->getJabatanId(), $req->jabatanId, $current?->getJabatanGolonganId());
        }
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/user');
    }
    public function delete(): void
    {
        $this->requireAdmin();
        $res = $this->deleteCmd->execute(new DeleteUserRequest((int)($_POST['id'] ?? 0), (int)$_SESSION['user']['id']));
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/user');
    }
    public function getById(): void
    {
        $res = $this->getById->execute(new GetUserByIdRequest((int)($_GET['id'] ?? 0)));
        header('Content-Type: application/json');
        if (!$res->found) {
            echo json_encode(null);
            return;
        }
        $u = $res->data;
        echo json_encode([
            'id' => $u->getId(),
            'nama' => $u->getNama(),
            'username' => $u->getUsername(),
            'email' => $u->getEmail(),
            'nip' => $u->getNip(),
            'no_telp' => $u->getNoTelp(),
            'alamat' => $u->getAlamat(),
            'role' => $u->getRole(),
            'jabatan_id' => $u->getJabatanId(),
            'gaji_pokok' => $u->getGajiPokok(),
            'jenis_kelamin' => $u->getJenisKelamin(),
            'is_active' => $u->getIsActive(),
            'riwayat_pendidikan' => $this->loadRiwayatPendidikan($u->getId()),
            'riwayat_jabatan' => $this->loadRiwayatJabatan($u->getId()),
            'riwayat_golongan' => $this->loadRiwayatGolongan($u->getId()),
        ]);
    }
    private function loadRiwayatPendidikan(int $userId): array
    {
        $db = \Infrastructure\AppDbContext::getInstance();
        return $db->fetchAll(
            'SELECT id, jenjang, nama_institusi, jurusan, tahun_lulus, keterangan FROM pegawai_riwayat_pendidikan WHERE user_id = ? ORDER BY id ASC',
            [$userId]
        );
    }

    private function loadRiwayatJabatan(int $userId): array
    {
        $db = \Infrastructure\AppDbContext::getInstance();
        return $db->fetchAll(
            'SELECT r.id, r.jabatan_id, r.golongan_id, r.tanggal_mulai, r.tanggal_selesai, r.keterangan, j.nama_jabatan, g.nama_golongan
             FROM pegawai_riwayat_jabatan r
             LEFT JOIN jabatan j ON j.id = r.jabatan_id
             LEFT JOIN golongan g ON g.id = r.golongan_id
             WHERE r.user_id = ?
             ORDER BY r.tanggal_mulai DESC, r.id ASC',
            [$userId]
        );
    }

    private function loadRiwayatGolongan(int $userId): array
    {
        $db = \Infrastructure\AppDbContext::getInstance();
        return $db->fetchAll(
            'SELECT r.id, r.golongan_id, r.tanggal_mulai, r.tanggal_selesai, r.keterangan, g.nama_golongan
             FROM pegawai_riwayat_golongan r
             LEFT JOIN golongan g ON g.id = r.golongan_id
             WHERE r.user_id = ?
             ORDER BY r.tanggal_mulai DESC, r.id ASC',
            [$userId]
        );
    }

    private function saveRiwayatPendidikan(int $userId, array $post): void
    {
        $db = \Infrastructure\AppDbContext::getInstance();
        $db->execute('DELETE FROM pegawai_riwayat_pendidikan WHERE user_id = ?', [$userId]);
        $jenjang = $post['pendidikan_jenjang'] ?? [];
        $namaInstitusi = $post['pendidikan_nama_institusi'] ?? [];
        $jurusan = $post['pendidikan_jurusan'] ?? [];
        $tahunLulus = $post['pendidikan_tahun_lulus'] ?? [];
        $keterangan = $post['pendidikan_keterangan'] ?? [];
        $count = max(count($jenjang), count($namaInstitusi), count($jurusan), count($tahunLulus), count($keterangan));
        for ($i = 0; $i < $count; $i++) {
            $jen = trim($jenjang[$i] ?? '');
            $nama = trim($namaInstitusi[$i] ?? '');
            $jur = trim($jurusan[$i] ?? '');
            $tahun = trim($tahunLulus[$i] ?? '');
            $ket = trim($keterangan[$i] ?? '');
            if ($jen === '' && $nama === '' && $jur === '' && $tahun === '' && $ket === '') {
                continue;
            }
            $db->execute(
                'INSERT INTO pegawai_riwayat_pendidikan (user_id, jenjang, nama_institusi, jurusan, tahun_lulus, keterangan, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())',
                [$userId, $jen, $nama, $jur, $tahun ?: null, $ket]
            );
        }
    }

    private function initRiwayatJabatanGolongan(int $userId, ?int $jabatanId): void
    {
        if ($jabatanId === null) {
            return;
        }
        $golonganId = $this->getGolonganIdByJabatan($jabatanId);
        $this->addRiwayatJabatan($userId, $jabatanId, $golonganId, 'Jabatan awal saat pendaftaran pegawai');
        if ($golonganId !== null) {
            $this->addRiwayatGolongan($userId, $golonganId, 'Golongan awal mengikuti jabatan');
        }
    }

    private function getGolonganIdByJabatan(?int $jabatanId): ?int
    {
        if ($jabatanId === null) {
            return null;
        }
        $db = \Infrastructure\AppDbContext::getInstance();
        $row = $db->fetchOne('SELECT golongan_id FROM jabatan WHERE id = ?', [$jabatanId]);
        return $row && $row['golongan_id'] ? (int)$row['golongan_id'] : null;
    }

    private function addRiwayatJabatan(int $userId, ?int $jabatanId, ?int $golonganId, string $keterangan = ''): void
    {
        if ($jabatanId === null) {
            return;
        }
        $db = \Infrastructure\AppDbContext::getInstance();
        $db->execute(
            'INSERT INTO pegawai_riwayat_jabatan (user_id, jabatan_id, golongan_id, tanggal_mulai, tanggal_selesai, keterangan, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())',
            [$userId, $jabatanId, $golonganId, date('Y-m-d'), null, $keterangan ?: 'Perubahan jabatan']
        );
    }

    private function addRiwayatGolongan(int $userId, ?int $golonganId, string $keterangan = ''): void
    {
        if ($golonganId === null) {
            return;
        }
        $db = \Infrastructure\AppDbContext::getInstance();
        $db->execute(
            'INSERT INTO pegawai_riwayat_golongan (user_id, golongan_id, tanggal_mulai, tanggal_selesai, keterangan, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
            [$userId, $golonganId, date('Y-m-d'), null, $keterangan ?: 'Perubahan golongan']
        );
    }

    private function appendRiwayatIfJabatanChanged(int $userId, ?int $oldJabatanId, ?int $newJabatanId, ?int $oldGolonganId): void
    {
        if ($oldJabatanId === $newJabatanId) {
            return;
        }
        $newGolonganId = $this->getGolonganIdByJabatan($newJabatanId);
        if ($newJabatanId !== null) {
            $this->addRiwayatJabatan($userId, $newJabatanId, $newGolonganId, 'Perubahan jabatan berdasarkan edit pengguna');
        }
        if ($newGolonganId !== null && $newGolonganId !== $oldGolonganId) {
            $this->addRiwayatGolongan($userId, $newGolonganId, 'Perubahan golongan mengikuti jabatan baru');
        }
    }

    private function redirect(string $p): void
    {
        header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . $p);
        exit;
    }
    private function requireAdmin(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/login');
            exit;
        }
        if (!in_array($_SESSION['user']['role'], ['admin_tu'])) {
            http_response_code(403);
            require BASE_PATH . '/08Bsui/errors/403.php';
            exit;
        }
    }
}
