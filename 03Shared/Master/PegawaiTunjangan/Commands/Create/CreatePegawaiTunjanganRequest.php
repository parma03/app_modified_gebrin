<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Commands\Create;

class CreatePegawaiTunjanganRequest
{
    public function __construct(
        public readonly int $userId,
        public readonly int $jenisTunjanganId,
        public readonly float $nominal = 0.0,
        public readonly ?string $keterangan = null,
        public readonly ?int $createdBy = null,
    ) {}
}
