<?php

declare(strict_types=1);

namespace WebApi\Master\PegawaiTunjangan;

use Application\Master\PegawaiTunjangan\Commands\Create\CreatePegawaiTunjanganCommand;
use Application\Master\PegawaiTunjangan\Commands\Update\UpdatePegawaiTunjanganCommand;
use Application\Master\PegawaiTunjangan\Commands\Delete\DeletePegawaiTunjanganCommand;
use Application\Master\PegawaiTunjangan\Queries\GetPegawaiTunjanganByIdQuery;
use Application\Master\PegawaiTunjangan\Queries\GetPegawaiTunjanganByListQuery;
use Application\Master\JenisTunjangan\Queries\GetJenisTunjanganByListQuery;
use Application\Master\User\Queries\GetUserByListQuery;
use Shared\Master\PegawaiTunjangan\Commands\Create\CreatePegawaiTunjanganRequest;
use Shared\Master\PegawaiTunjangan\Commands\Update\UpdatePegawaiTunjanganRequest;
use Shared\Master\PegawaiTunjangan\Commands\Delete\DeletePegawaiTunjanganRequest;
use Shared\Master\PegawaiTunjangan\Queries\GetById\GetPegawaiTunjanganByIdRequest;
use Shared\Master\PegawaiTunjangan\Queries\GetByList\GetPegawaiTunjanganByListRequest;

class PegawaiTunjanganController
{
    public function __construct(
        private CreatePegawaiTunjanganCommand $createCmd,
        private UpdatePegawaiTunjanganCommand $updateCmd,
        private DeletePegawaiTunjanganCommand $deleteCmd,
        private GetPegawaiTunjanganByIdQuery $getById,
        private GetPegawaiTunjanganByListQuery $getList,
        private GetJenisTunjanganByListQuery $jenisList,
        private GetUserByListQuery $userList,
    ) {}

    public function index(): void
    {
        $this->requireAdmin();
        $search = trim($_GET['search'] ?? '');
        $list = $this->getList->execute(new GetPegawaiTunjanganByListRequest($search))->data;
        $jenis = $this->jenisList->execute(new \Shared\Master\JenisTunjangan\Queries\GetByList\GetJenisTunjanganByListRequest())->data;
        $users = $this->userList->execute(new \Shared\Master\User\Queries\GetByList\GetUserByListRequest())->data;
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require BASE_PATH . '/08Bsui/master/tunjangan/pegawai/index.php';
    }

    public function create(): void
    {
        $this->requireAdmin();
        $req = new CreatePegawaiTunjanganRequest(
            userId: (int)($_POST['user_id'] ?? 0),
            jenisTunjanganId: (int)($_POST['jenis_tunjangan_id'] ?? 0),
            nominal: (float)($_POST['nominal'] ?? 0),
            keterangan: trim($_POST['keterangan'] ?? ''),
            createdBy: (int)$_SESSION['user']['id'],
        );
        $res = $this->createCmd->execute($req);
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/pegawai_tunjangan');
    }

    public function update(): void
    {
        $this->requireAdmin();
        $req = new UpdatePegawaiTunjanganRequest(
            id: (int)($_POST['id'] ?? 0),
            jenisTunjanganId: (int)($_POST['jenis_tunjangan_id'] ?? 0),
            nominal: (float)($_POST['nominal'] ?? 0),
            keterangan: trim($_POST['keterangan'] ?? ''),
            updatedBy: (int)$_SESSION['user']['id'],
        );
        $res = $this->updateCmd->execute($req);
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/pegawai_tunjangan');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $res = $this->deleteCmd->execute(new DeletePegawaiTunjanganRequest((int)($_POST['id'] ?? 0), (int)$_SESSION['user']['id']));
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/pegawai_tunjangan');
    }

    public function getById(): void
    {
        $res = $this->getById->execute(new GetPegawaiTunjanganByIdRequest((int)($_GET['id'] ?? 0)));
        header('Content-Type: application/json');
        if ($res->found && $res->data) {
            echo json_encode(['id' => $res->data->getId(), 'user_id' => $res->data->getUserId(), 'jenis_tunjangan_id' => $res->data->getJenisTunjanganId(), 'nominal' => $res->data->getNominal(), 'keterangan' => $res->data->getKeterangan()]);
        } else {
            echo json_encode(null);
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
