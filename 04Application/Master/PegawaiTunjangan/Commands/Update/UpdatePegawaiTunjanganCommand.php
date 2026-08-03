<?php

declare(strict_types=1);

namespace Application\Master\PegawaiTunjangan\Commands\Update;

use Shared\Master\PegawaiTunjangan\Commands\Update\UpdatePegawaiTunjanganRequest;
use Shared\Master\PegawaiTunjangan\Commands\Update\UpdatePegawaiTunjanganResponse;
use Client\Master\PegawaiTunjangan\PegawaiTunjanganService;

class UpdatePegawaiTunjanganCommand
{
    public function __construct(private PegawaiTunjanganService $service) {}
    public function execute(UpdatePegawaiTunjanganRequest $req): UpdatePegawaiTunjanganResponse
    {
        $entity = $this->service->getById($req->id);
        if (!$entity) return new UpdatePegawaiTunjanganResponse(false, 'Data tunjangan tidak ditemukan.');
        $entity->update($req->jenisTunjanganId, $req->nominal, $req->keterangan, $req->updatedBy);
        $this->service->save($entity);
        return new UpdatePegawaiTunjanganResponse(true, 'Data tunjangan diperbarui.');
    }
}
