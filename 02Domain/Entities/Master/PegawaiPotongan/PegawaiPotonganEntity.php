<?php

declare(strict_types=1);

namespace Domain\Entities\Master\PegawaiPotongan;

use Domain\Abstracts\AuditableEntity;

class PegawaiPotonganEntity extends AuditableEntity
{
    private int    $userId;
    private int    $jenisPotonganId;
    private float  $nominal = 0.0;
    private ?string $keterangan = null;

    public function getUserId(): int
    {
        return $this->userId;
    }
    public function getJenisPotonganId(): int
    {
        return $this->jenisPotonganId;
    }
    public function getNominal(): float
    {
        return $this->nominal;
    }
    public function getKeterangan(): ?string
    {
        return $this->keterangan;
    }

    public function setUserId(int $v): void
    {
        $this->userId = $v;
    }
    public function setJenisPotonganId(int $v): void
    {
        $this->jenisPotonganId = $v;
    }
    public function setNominal(float $v): void
    {
        $this->nominal = $v;
    }
    public function setKeterangan(?string $v): void
    {
        $this->keterangan = $v;
    }

    public static function create(int $userId, int $jenisPotonganId, float $nominal = 0.0, ?string $keterangan = null, ?int $userIdCreator = null): self
    {
        $e = new self();
        $e->setUserId($userId);
        $e->setJenisPotonganId($jenisPotonganId);
        $e->setNominal($nominal);
        $e->setKeterangan($keterangan);
        $e->markCreated($userIdCreator);
        return $e;
    }

    public function update(int $jenisPotonganId, float $nominal, ?string $keterangan = null, ?int $updatedBy = null): void
    {
        $this->setJenisPotonganId($jenisPotonganId);
        $this->setNominal($nominal);
        $this->setKeterangan($keterangan);
        $this->markUpdated($updatedBy);
    }
}
