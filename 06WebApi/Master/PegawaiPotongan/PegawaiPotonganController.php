<?php

declare(strict_types=1);

namespace WebApi\Master\PegawaiPotongan;

use Client\Master\PegawaiPotongan\PegawaiPotonganService;
use Client\Master\JenisPotongan\JenisPotonganService;
use Client\Master\User\UserService;

class PegawaiPotonganController
{
    public function __construct(private PegawaiPotonganService $service, private JenisPotonganService $jenisService, private UserService $userService) {}

    public function index(): void
    {
        $this->requireAdmin();
        $search = trim($_GET['search'] ?? '');
        $list = $this->service->getAll($search);
        $users = $this->userService->getAll();
        $jenis = $this->jenisService->getAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require BASE_PATH . '/08Bsui/master/potongan/pegawai/index.php';
    }

    public function create(): void
    {
        $this->requireAdmin();
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\PegawaiPotongan\PegawaiPotonganService($db);
        $e = new \Domain\Entities\Master\PegawaiPotongan\PegawaiPotonganEntity();
        $e->setUserId((int)($_POST['user_id'] ?? 0));
        $e->setJenisPotonganId((int)($_POST['jenis_potongan_id'] ?? 0));
        $e->setNominal((float)($_POST['nominal'] ?? 0));
        $e->setKeterangan(trim($_POST['keterangan'] ?? ''));
        $e->markCreated((int)$_SESSION['user']['id']);
        $svc->save($e);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pegawai potongan berhasil dibuat.'];
        $this->redirect('/master/pegawai_potongan');
    }

    public function update(): void
    {
        $this->requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\PegawaiPotongan\PegawaiPotonganService($db);
        $e = $svc->getById($id);
        if ($e) {
            $e->setJenisPotonganId((int)($_POST['jenis_potongan_id'] ?? 0));
            $e->setNominal((float)($_POST['nominal'] ?? 0));
            $e->setKeterangan(trim($_POST['keterangan'] ?? ''));
            $e->markUpdated((int)$_SESSION['user']['id']);
            $svc->save($e);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pegawai potongan diperbarui.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Data tidak ditemukan.'];
        }
        $this->redirect('/master/pegawai_potongan');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\PegawaiPotongan\PegawaiPotonganService($db);
        $svc->delete($id, (int)$_SESSION['user']['id']);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pegawai potongan dihapus.'];
        $this->redirect('/master/pegawai_potongan');
    }

    public function getById(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\PegawaiPotongan\PegawaiPotonganService($db);
        $e = $svc->getById($id);
        header('Content-Type: application/json');
        if (!$e) {
            echo json_encode(null);
            return;
        }
        echo json_encode([
            'id' => $e->getId(),
            'user_id' => $e->getUserId(),
            'jenis_potongan_id' => $e->getJenisPotonganId(),
            'nominal' => $e->getNominal(),
            'keterangan' => $e->getKeterangan(),
        ]);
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
        if ($_SESSION['user']['role'] !== 'admin_tu') {
            http_response_code(403);
            require BASE_PATH . '/08Bsui/errors/403.php';
            exit;
        }
    }
}
