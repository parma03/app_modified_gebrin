<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Queries\GetById;

class GetPegawaiTunjanganByIdRequest
{
    public function __construct(public readonly int $id) {}
}
