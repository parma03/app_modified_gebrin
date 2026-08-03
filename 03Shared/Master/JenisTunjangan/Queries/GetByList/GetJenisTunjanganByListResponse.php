<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Queries\GetByList;

class GetJenisTunjanganByListResponse
{
    public function __construct(public readonly array $data) {}
}
