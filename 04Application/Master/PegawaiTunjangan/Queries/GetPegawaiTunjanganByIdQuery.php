<?php

declare(strict_types=1);

namespace Application\Master\PegawaiTunjangan\Queries;

use Shared\Master\PegawaiTunjangan\Queries\GetById\GetPegawaiTunjanganByIdRequest;
use Shared\Master\PegawaiTunjangan\Queries\GetById\GetPegawaiTunjanganByIdResponse;
use Client\Master\PegawaiTunjangan\PegawaiTunjanganService;

class GetPegawaiTunjanganByIdQuery
{
    public function __construct(private PegawaiTunjanganService $service) {}
    public function execute(GetPegawaiTunjanganByIdRequest $req): GetPegawaiTunjanganByIdResponse
    {
        $row = $this->service->getById($req->id);
        return new GetPegawaiTunjanganByIdResponse($row, $row !== null);
    }
}
