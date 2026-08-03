<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Commands\Delete;

class DeleteJenisTunjanganRequest
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $userId = null,
    ) {}
}
