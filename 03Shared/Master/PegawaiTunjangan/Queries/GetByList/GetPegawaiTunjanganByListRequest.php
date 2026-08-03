<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Queries\GetByList;

class GetPegawaiTunjanganByListRequest
{
    public function __construct(public readonly string $search = '') {}
}
