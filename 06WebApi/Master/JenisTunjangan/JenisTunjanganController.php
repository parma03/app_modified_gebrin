<?php

declare(strict_types=1);

namespace WebApi\Master\JenisTunjangan;

use Application\Master\JenisTunjangan\Commands\Create\CreateJenisTunjanganCommand;
use Application\Master\JenisTunjangan\Commands\Update\UpdateJenisTunjanganCommand;
use Application\Master\JenisTunjangan\Commands\Delete\DeleteJenisTunjanganCommand;
use Application\Master\JenisTunjangan\Queries\GetJenisTunjanganByIdQuery;
use Application\Master\JenisTunjangan\Queries\GetJenisTunjanganByListQuery;
use Shared\Master\JenisTunjangan\Commands\Create\CreateJenisTunjanganRequest;
use Shared\Master\JenisTunjangan\Commands\Update\UpdateJenisTunjanganRequest;
use Shared\Master\JenisTunjangan\Commands\Delete\DeleteJenisTunjanganRequest;
use Shared\Master\JenisTunjangan\Queries\GetById\GetJenisTunjanganByIdRequest;
use Shared\Master\JenisTunjangan\Queries\GetByList\GetJenisTunjanganByListRequest;

class JenisTunjanganController
{
    public function __construct(
        private CreateJenisTunjanganCommand $createCmd,
        private UpdateJenisTunjanganCommand $updateCmd,
        private DeleteJenisTunjanganCommand $deleteCmd,
        private GetJenisTunjanganByIdQuery $getById,
        private GetJenisTunjanganByListQuery $getList,
    ) {}

    public function index(): void
    {
        $this->requireAdmin();
        $search = trim($_GET['search'] ?? '');
        $list = $this->getList->execute(new GetJenisTunjanganByListRequest($search))->data;
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require BASE_PATH . '/08Bsui/master/tunjangan/jenis/index.php';
    }

    public function create(): void
    {
        $this->requireAdmin();
        $req = new CreateJenisTunjanganRequest(
            kode: trim($_POST['kode'] ?? ''),
            nama: trim($_POST['nama'] ?? ''),
            isActive: isset($_POST['is_active']) ? (bool)$_POST['is_active'] : true,
            userId: (int)$_SESSION['user']['id'],
        );
        $res = $this->createCmd->execute($req);
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/jenis_tunjangan');
    }

    public function update(): void
    {
        $this->requireAdmin();
        $req = new UpdateJenisTunjanganRequest(
            id: (int)($_POST['id'] ?? 0),
            kode: trim($_POST['kode'] ?? ''),
            nama: trim($_POST['nama'] ?? ''),
            isActive: isset($_POST['is_active']) ? (bool)$_POST['is_active'] : true,
            userId: (int)$_SESSION['user']['id'],
        );
        $res = $this->updateCmd->execute($req);
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/jenis_tunjangan');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $res = $this->deleteCmd->execute(new DeleteJenisTunjanganRequest((int)($_POST['id'] ?? 0), (int)$_SESSION['user']['id']));
        $_SESSION['flash'] = ['type' => $res->success ? 'success' : 'danger', 'msg' => $res->message];
        $this->redirect('/master/jenis_tunjangan');
    }

    public function getById(): void
    {
        $res = $this->getById->execute(new GetJenisTunjanganByIdRequest((int)($_GET['id'] ?? 0)));
        header('Content-Type: application/json');
        echo json_encode($res->found ? ['id' => $res->data->getId(), 'kode' => $res->data->getKode(), 'nama' => $res->data->getNama(), 'is_active' => $res->data->getIsActive()] : null);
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
