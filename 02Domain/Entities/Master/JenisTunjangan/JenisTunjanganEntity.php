<?php

declare(strict_types=1);

namespace Domain\Entities\Master\JenisTunjangan;

use Domain\Abstracts\AuditableEntity;

class JenisTunjanganEntity extends AuditableEntity
{
    private string $kode = '';
    private string $nama = '';
    private bool   $isActive = true;

    public function getKode(): string
    {
        return $this->kode;
    }
    public function getNama(): string
    {
        return $this->nama;
    }
    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function setKode(string $v): void
    {
        $this->kode = $v;
    }
    public function setNama(string $v): void
    {
        $this->nama = $v;
    }
    public function setIsActive(bool $v): void
    {
        $this->isActive = $v;
    }

    public static function create(string $kode, string $nama, bool $isActive = true, ?int $userId = null): self
    {
        $e = new self();
        $e->setKode($kode);
        $e->setNama($nama);
        $e->setIsActive($isActive);
        $e->markCreated($userId);
        return $e;
    }

    public function update(string $kode, string $nama, bool $isActive = true, ?int $userId = null): void
    {
        $this->setKode($kode);
        $this->setNama($nama);
        $this->setIsActive($isActive);
        $this->markUpdated($userId);
    }
}
