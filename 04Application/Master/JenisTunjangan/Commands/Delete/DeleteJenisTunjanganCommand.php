<?php

declare(strict_types=1);

namespace Application\Master\JenisTunjangan\Commands\Delete;

use Shared\Master\JenisTunjangan\Commands\Delete\DeleteJenisTunjanganRequest;
use Shared\Master\JenisTunjangan\Commands\Delete\DeleteJenisTunjanganResponse;
use Client\Master\JenisTunjangan\JenisTunjanganService;

class DeleteJenisTunjanganCommand
{
    public function __construct(private JenisTunjanganService $service) {}
    public function execute(DeleteJenisTunjanganRequest $req): DeleteJenisTunjanganResponse
    {
        $exists = $this->service->getById($req->id);
        if (!$exists) return new DeleteJenisTunjanganResponse(false, 'Jenis tunjangan tidak ditemukan.');
        $this->service->delete($req->id, $req->userId ?? null);
        return new DeleteJenisTunjanganResponse(true, 'Jenis tunjangan dihapus.');
    }
}
