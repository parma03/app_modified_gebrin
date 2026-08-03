<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Queries\GetById;

use Domain\Entities\Master\PegawaiTunjangan\PegawaiTunjanganEntity;

class GetPegawaiTunjanganByIdResponse
{
    public function __construct(public readonly ?PegawaiTunjanganEntity $data, public readonly bool $found) {}
}
