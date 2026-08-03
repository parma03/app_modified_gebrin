<?php

declare(strict_types=1);

namespace Application\Master\PegawaiTunjangan\Queries;

use Shared\Master\PegawaiTunjangan\Queries\GetByList\GetPegawaiTunjanganByListRequest;
use Shared\Master\PegawaiTunjangan\Queries\GetByList\GetPegawaiTunjanganByListResponse;
use Client\Master\PegawaiTunjangan\PegawaiTunjanganService;

class GetPegawaiTunjanganByListQuery
{
    public function __construct(private PegawaiTunjanganService $service) {}
    public function execute(GetPegawaiTunjanganByListRequest $req): GetPegawaiTunjanganByListResponse
    {
        $rows = $this->service->getAll($req->search);
        return new GetPegawaiTunjanganByListResponse($rows);
    }
}
