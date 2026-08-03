<?php

declare(strict_types=1);

namespace Application\Master\JenisTunjangan\Queries;

use Shared\Master\JenisTunjangan\Queries\GetByList\GetJenisTunjanganByListRequest;
use Shared\Master\JenisTunjangan\Queries\GetByList\GetJenisTunjanganByListResponse;
use Client\Master\JenisTunjangan\JenisTunjanganService;

class GetJenisTunjanganByListQuery
{
    public function __construct(private JenisTunjanganService $service) {}
    public function execute(GetJenisTunjanganByListRequest $req): GetJenisTunjanganByListResponse
    {
        $rows = $this->service->getAll($req->search);
        return new GetJenisTunjanganByListResponse($rows);
    }
}
