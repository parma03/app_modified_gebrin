<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Commands\Delete;

class DeletePegawaiTunjanganRequest
{
    public function __construct(public readonly int $id, public readonly ?int $deletedBy = null) {}
}
