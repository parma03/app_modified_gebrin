<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Commands\Create;

class CreateJenisTunjanganRequest
{
    public function __construct(
        public readonly string $kode,
        public readonly string $nama,
        public readonly bool $isActive = true,
        public readonly ?int $userId = null,
    ) {}
}
