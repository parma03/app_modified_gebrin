<?php

declare(strict_types=1);

namespace Application\Master\JenisTunjangan\Queries;

use Shared\Master\JenisTunjangan\Queries\GetById\GetJenisTunjanganByIdRequest;
use Shared\Master\JenisTunjangan\Queries\GetById\GetJenisTunjanganByIdResponse;
use Client\Master\JenisTunjangan\JenisTunjanganService;

class GetJenisTunjanganByIdQuery
{
    public function __construct(private JenisTunjanganService $service) {}
    public function execute(GetJenisTunjanganByIdRequest $req): GetJenisTunjanganByIdResponse
    {
        $row = $this->service->getById($req->id);
        return new GetJenisTunjanganByIdResponse($row, $row !== null);
    }
}
