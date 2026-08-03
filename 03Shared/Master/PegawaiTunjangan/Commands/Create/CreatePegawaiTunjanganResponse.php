<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Commands\Create;

class CreatePegawaiTunjanganResponse
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message = '',
        public readonly int $id = 0,
    ) {}
}
