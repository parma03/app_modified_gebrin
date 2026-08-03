<?php

declare(strict_types=1);

namespace Application\Master\PegawaiTunjangan\Commands\Delete;

use Shared\Master\PegawaiTunjangan\Commands\Delete\DeletePegawaiTunjanganRequest;
use Shared\Master\PegawaiTunjangan\Commands\Delete\DeletePegawaiTunjanganResponse;
use Client\Master\PegawaiTunjangan\PegawaiTunjanganService;

class DeletePegawaiTunjanganCommand
{
    public function __construct(private PegawaiTunjanganService $service) {}
    public function execute(DeletePegawaiTunjanganRequest $req): DeletePegawaiTunjanganResponse
    {
        $exists = $this->service->getById($req->id);
        if (!$exists) return new DeletePegawaiTunjanganResponse(false, 'Data tunjangan tidak ditemukan.');
        $this->service->delete($req->id, $req->deletedBy ?? null);
        return new DeletePegawaiTunjanganResponse(true, 'Data tunjangan dihapus.');
    }
}
