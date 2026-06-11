<?php

declare(strict_types=1);

namespace Domain\Entities\Master\Golongan;

use Domain\Abstracts\AuditableEntity;

class GolonganEntity extends AuditableEntity
{
    private string $kodeGolongan  = '';
    private string $namaGolongan  = '';
    private float  $gajiPokok     = 0;
    private float  $tunjangan     = 0;

    public function getKodeGolongan(): string
    {
        return $this->kodeGolongan;
    }
    public function getNamaGolongan(): string
    {
        return $this->namaGolongan;
    }
    public function getGajiPokok(): float
    {
        return $this->gajiPokok;
    }
    public function getTunjangan(): float
    {
        return $this->tunjangan;
    }

    public function setKodeGolongan(string $v): void
    {
        $this->kodeGolongan = $v;
    }
    public function setNamaGolongan(string $v): void
    {
        $this->namaGolongan = $v;
    }
    public function setGajiPokok(float $v): void
    {
        $this->gajiPokok = $v;
    }
    public function setTunjangan(float $v): void
    {
        $this->tunjangan = $v;
    }

    public static function create(
        string $kodeGolongan,
        string $namaGolongan,
        float  $gajiPokok,
        float  $tunjangan,
        ?int   $userId = null
    ): self {
        $entity = new self();
        $entity->setKodeGolongan($kodeGolongan);
        $entity->setNamaGolongan($namaGolongan);
        $entity->setGajiPokok($gajiPokok);
        $entity->setTunjangan($tunjangan);
        $entity->markCreated($userId);
        return $entity;
    }

    public function update(
        string $kodeGolongan,
        string $namaGolongan,
        float  $gajiPokok,
        float  $tunjangan,
        ?int   $userId = null
    ): void {
        $this->setKodeGolongan($kodeGolongan);
        $this->setNamaGolongan($namaGolongan);
        $this->setGajiPokok($gajiPokok);
        $this->setTunjangan($tunjangan);
        $this->markUpdated($userId);
    }
}
