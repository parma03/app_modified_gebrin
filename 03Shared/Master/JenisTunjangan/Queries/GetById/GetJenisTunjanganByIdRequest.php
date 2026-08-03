<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Queries\GetById;

class GetJenisTunjanganByIdRequest
{
    public function __construct(public readonly int $id) {}
}
