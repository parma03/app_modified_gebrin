<?php

declare(strict_types=1);

namespace Shared\Master\JenisTunjangan\Queries\GetById;

use Domain\Entities\Master\JenisTunjangan\JenisTunjanganEntity;

class GetJenisTunjanganByIdResponse
{
    public function __construct(
        public readonly ?JenisTunjanganEntity $data,
        public readonly bool $found,
    ) {}
}
