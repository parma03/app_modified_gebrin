<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Commands\Delete;

class DeleteJenisTunjanganResponse
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message = '',
    ) {}
}
