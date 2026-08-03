<?php

declare(strict_types=1);

namespace Application\Master\PegawaiTunjangan\Commands\Create;

use Shared\Master\PegawaiTunjangan\Commands\Create\CreatePegawaiTunjanganRequest;
use Shared\Master\PegawaiTunjangan\Commands\Create\CreatePegawaiTunjanganResponse;
use Client\Master\PegawaiTunjangan\PegawaiTunjanganService;
use Domain\Entities\Master\PegawaiTunjangan\PegawaiTunjanganEntity;

class CreatePegawaiTunjanganCommand
{
    public function __construct(private PegawaiTunjanganService $service) {}
    public function execute(CreatePegawaiTunjanganRequest $req): CreatePegawaiTunjanganResponse
    {
        $entity = PegawaiTunjanganEntity::create($req->userId, $req->jenisTunjanganId, $req->nominal, $req->keterangan, $req->createdBy);
        $id = $this->service->save($entity);
        return new CreatePegawaiTunjanganResponse(true, 'Tunjangan pegawai berhasil ditambahkan.', $id);
    }
}
