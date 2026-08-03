<?php

declare(strict_types=1);

namespace Domain\Entities\Master\PegawaiTunjangan;

use Domain\Abstracts\AuditableEntity;

class PegawaiTunjanganEntity extends AuditableEntity
{
    private int    $userId;
    private int    $jenisTunjanganId;
    private float  $nominal = 0.0;
    private ?string $keterangan = null;

    public function getUserId(): int
    {
        return $this->userId;
    }
    public function getJenisTunjanganId(): int
    {
        return $this->jenisTunjanganId;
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
    public function setJenisTunjanganId(int $v): void
    {
        $this->jenisTunjanganId = $v;
    }
    public function setNominal(float $v): void
    {
        $this->nominal = $v;
    }
    public function setKeterangan(?string $v): void
    {
        $this->keterangan = $v;
    }

    public static function create(int $userId, int $jenisTunjanganId, float $nominal = 0.0, ?string $keterangan = null, ?int $userIdCreator = null): self
    {
        $e = new self();
        $e->setUserId($userId);
        $e->setJenisTunjanganId($jenisTunjanganId);
        $e->setNominal($nominal);
        $e->setKeterangan($keterangan);
        $e->markCreated($userIdCreator);
        return $e;
    }

    public function update(int $jenisTunjanganId, float $nominal, ?string $keterangan = null, ?int $updatedBy = null): void
    {
        $this->setJenisTunjanganId($jenisTunjanganId);
        $this->setNominal($nominal);
        $this->setKeterangan($keterangan);
        $this->markUpdated($updatedBy);
    }
}
