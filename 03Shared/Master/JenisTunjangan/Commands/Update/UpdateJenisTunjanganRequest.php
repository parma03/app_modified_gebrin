<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Commands\Update;

class UpdateJenisTunjanganRequest
{
    public function __construct(
        public readonly int $id,
        public readonly string $kode,
        public readonly string $nama,
        public readonly bool $isActive = true,
        public readonly ?int $userId = null,
    ) {}
}
