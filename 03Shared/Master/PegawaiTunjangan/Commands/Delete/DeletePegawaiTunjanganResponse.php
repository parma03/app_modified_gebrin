<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Commands\Delete;

class DeletePegawaiTunjanganResponse
{
    public function __construct(public readonly bool $success, public readonly string $message = '') {}
}
