<?php

declare(strict_types=1);

namespace WebApi\Master\JenisPotongan;

use Client\Master\JenisPotongan\JenisPotonganService;

class JenisPotonganController
{
    public function __construct(private JenisPotonganService $service) {}

    public function index(): void
    {
        $this->requireAdmin();
        $search = trim($_GET['search'] ?? '');
        $list = $this->service->getAll($search);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require BASE_PATH . '/08Bsui/master/potongan/jenis/index.php';
    }

    public function create(): void
    {
        $this->requireAdmin();
        $kode = trim($_POST['kode'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $isActive = isset($_POST['is_active']) ? (bool)$_POST['is_active'] : true;
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\JenisPotongan\JenisPotonganService($db);
        $e = new \Domain\Entities\Master\JenisPotongan\JenisPotonganEntity();
        $e->setKode($kode);
        $e->setNama($nama);
        $e->setIsActive($isActive);
        $e->markCreated((int)$_SESSION['user']['id']);
        $id = $svc->save($e);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Jenis potongan berhasil dibuat.'];
        $this->redirect('/master/jenis_potongan');
    }

    public function update(): void
    {
        $this->requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $kode = trim($_POST['kode'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $isActive = isset($_POST['is_active']) ? (bool)$_POST['is_active'] : true;
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\JenisPotongan\JenisPotonganService($db);
        $e = $svc->getById($id);
        if ($e) {
            $e->setKode($kode);
            $e->setNama($nama);
            $e->setIsActive($isActive);
            $e->markUpdated((int)$_SESSION['user']['id']);
            $svc->save($e);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Jenis potongan diperbarui.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Data tidak ditemukan.'];
        }
        $this->redirect('/master/jenis_potongan');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\JenisPotongan\JenisPotonganService($db);
        $svc->delete($id);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Jenis potongan dihapus.'];
        $this->redirect('/master/jenis_potongan');
    }

    public function getById(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $db = \Infrastructure\AppDbContext::getInstance();
        $svc = new \Client\Master\JenisPotongan\JenisPotonganService($db);
        $e = $svc->getById($id);
        header('Content-Type: application/json');
        if (!$e) {
            echo json_encode(null);
            return;
        }
        echo json_encode(['id' => $e->getId(), 'kode' => $e->getKode(), 'nama' => $e->getNama(), 'is_active' => $e->getIsActive()]);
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
