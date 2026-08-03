<?php

declare(strict_types=1);

namespace Shared\Master\PegawaiTunjangan\Commands\Update;

class UpdatePegawaiTunjanganRequest
{
    public function __construct(
        public readonly int $id,
        public readonly int $jenisTunjanganId,
        public readonly float $nominal = 0.0,
        public readonly ?string $keterangan = null,
        public readonly ?int $updatedBy = null,
    ) {}
}
