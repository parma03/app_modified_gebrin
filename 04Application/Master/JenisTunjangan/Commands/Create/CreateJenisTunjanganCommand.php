<?php

declare(strict_types=1);

namespace Application\Master\JenisTunjangan\Commands\Create;

use Shared\Master\JenisTunjangan\Commands\Create\CreateJenisTunjanganRequest;
use Shared\Master\JenisTunjangan\Commands\Create\CreateJenisTunjanganResponse;
use Client\Master\JenisTunjangan\JenisTunjanganService;
use Domain\Entities\Master\JenisTunjangan\JenisTunjanganEntity;

class CreateJenisTunjanganCommand
{
    public function __construct(private JenisTunjanganService $service) {}
    public function execute(CreateJenisTunjanganRequest $req): CreateJenisTunjanganResponse
    {
        if ($this->service->existsByKode($req->kode)) {
            return new CreateJenisTunjanganResponse(false, 'Kode jenis tunjangan sudah digunakan.');
        }
        $entity = JenisTunjanganEntity::create($req->kode, $req->nama, $req->isActive, $req->userId);
        $id = $this->service->save($entity);
        return new CreateJenisTunjanganResponse(true, 'Jenis tunjangan berhasil ditambahkan.', $id);
    }
}
