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
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        if ($res->success) $_SESSION['user']['nama'] = $req->nama;
        $this->redirect('/profile');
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
