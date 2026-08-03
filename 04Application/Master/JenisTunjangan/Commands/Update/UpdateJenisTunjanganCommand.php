<?php

declare(strict_types=1);

namespace Application\Master\JenisTunjangan\Commands\Update;

use Shared\Master\JenisTunjangan\Commands\Update\UpdateJenisTunjanganRequest;
use Shared\Master\JenisTunjangan\Commands\Update\UpdateJenisTunjanganResponse;
use Client\Master\JenisTunjangan\JenisTunjanganService;

class UpdateJenisTunjanganCommand
{
    public function __construct(private JenisTunjanganService $service) {}
    public function execute(UpdateJenisTunjanganRequest $req): UpdateJenisTunjanganResponse
    {
        $entity = $this->service->getById($req->id);
        if (!$entity) return new UpdateJenisTunjanganResponse(false, 'Jenis tunjangan tidak ditemukan.');
        if ($this->service->existsByKode($req->kode, $req->id)) {
            return new UpdateJenisTunjanganResponse(false, 'Kode sudah digunakan.');
        }
        $entity->update($req->kode, $req->nama, $req->isActive, $req->userId);
        $this->service->save($entity);
        return new UpdateJenisTunjanganResponse(true, 'Jenis tunjangan berhasil diperbarui.');
    }
}
