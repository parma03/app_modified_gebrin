<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Commands\Update;

class UpdatePegawaiTunjanganResponse
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message = '',
    ) {}
}
