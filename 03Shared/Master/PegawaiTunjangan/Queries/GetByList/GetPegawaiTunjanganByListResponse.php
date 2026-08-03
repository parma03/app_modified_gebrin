<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Queries\GetByList;

class GetPegawaiTunjanganByListResponse
{
    public function __construct(public readonly array $data) {}
}
