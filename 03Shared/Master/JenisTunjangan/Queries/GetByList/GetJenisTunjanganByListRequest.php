<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Queries\GetByList;

class GetJenisTunjanganByListRequest
{
    public function __construct(public readonly string $search = '') {}
}
