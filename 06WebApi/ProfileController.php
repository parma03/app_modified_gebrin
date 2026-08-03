<?php

declare(strict_types=1);

namespace WebApi;

use Application\Master\User\Commands\Update\UpdateUserCommand;
use Application\Master\User\Queries\GetUserByIdQuery;
use Shared\Master\User\Commands\Update\UpdateUserRequest;
use Shared\Master\User\Queries\GetById\GetUserByIdRequest;

class ProfileController
{
    public function __construct(
        private UpdateUserCommand $updateCommand,
        private GetUserByIdQuery  $getByIdQuery,
    ) {}
    public function index(): void
    {
        $this->requireAuth();
        $id     = (int)$_SESSION['user']['id'];
        $res    = $this->getByIdQuery->execute(new GetUserByIdRequest($id));
        $user   = $res->data;
        $riwayatPendidikan = $this->loadRiwayatPendidikan($id);
        $flash  = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require BASE_PATH . '/08Bsui/profile/index.php';
    }
    public function update(): void
    {
        $this->requireAuth();
        $id      = (int)$_SESSION['user']['id'];
        $current = $this->getByIdQuery->execute(new GetUserByIdRequest($id))->data;
        $req = new UpdateUserRequest(
            id: $id,
            nama: trim($_POST['nama'] ?? ''),
            email: trim($_POST['email'] ?? ''),
            nip: trim($_POST['nip'] ?? ''),
            noTelp: trim($_POST['no_telp'] ?? ''),
            alamat: trim($_POST['alamat'] ?? ''),
            role: $_SESSION['user']['role'],
            jabatanId: $current?->getJabatanId(),
            gajiPokok: $current?->getGajiPokok() ?? 0,
            jenisKelamin: $_POST['jenis_kelamin'] ?? 'L',
            isActive: true,
            password: $_POST['password_baru'] ?? '',
            userId: $id,
        );
        $res = $this->updateCommand->execute($req);
        if ($res->success) {
            $this->saveRiwayatPendidikan($id, $_POST);
            $_SESSION['user']['nama'] = $req->nama;
        }
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/profile');
    }
    private function loadRiwayatPendidikan(int $userId): array
    {
        $db = \Infrastructure\AppDbContext::getInstance();
        return $db->fetchAll(
            'SELECT id, jenjang, nama_institusi, jurusan, tahun_lulus, keterangan FROM pegawai_riwayat_pendidikan WHERE user_id = ? ORDER BY id ASC',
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
    private function redirect(string $path): void
    {
        $base = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        header('Location: ' . rtrim($base, '/') . $path);
        exit;
    }
    private function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . dirname($_SERVER['SCRIPT_NAME'] ?? '') . '/login');
            exit;
        }
    }
}
