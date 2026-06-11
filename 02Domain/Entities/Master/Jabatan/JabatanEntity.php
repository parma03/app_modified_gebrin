<?php

declare(strict_types=1);

namespace Domain\Entities\Master\Jabatan;

use Domain\Abstracts\AuditableEntity;

class JabatanEntity extends AuditableEntity
{
    private string $namaJabatan  = '';
    private string $jenis        = ''; // guru | staff
    private ?int   $golonganId   = null;
    private string $keterangan   = '';

    // Join fields (not stored)
    private ?string $namaGolongan  = null;
    private ?float  $gajiPokok     = null;
    private ?float  $tunjangan     = null;
    private ?string $kodeGolongan  = null;

    public function getNamaJabatan(): string
    {
        return $this->namaJabatan;
    }
    public function getJenis(): string
    {
        return $this->jenis;
    }
    public function getGolonganId(): ?int
    {
        return $this->golonganId;
    }
    public function getKeterangan(): string
    {
        return $this->keterangan;
    }
    public function getNamaGolongan(): ?string
    {
        return $this->namaGolongan;
    }
    public function getGajiPokok(): ?float
    {
        return $this->gajiPokok;
    }
    public function getTunjangan(): ?float
    {
        return $this->tunjangan;
    }
    public function getKodeGolongan(): ?string
    {
        return $this->kodeGolongan;
    }

    public function setNamaJabatan(string $v): void
    {
        $this->namaJabatan = $v;
    }
    public function setJenis(string $v): void
    {
        $this->jenis = $v;
    }
    public function setGolonganId(?int $v): void
    {
        $this->golonganId = $v;
    }
    public function setKeterangan(string $v): void
    {
        $this->keterangan = $v;
    }
    public function setNamaGolongan(?string $v): void
    {
        $this->namaGolongan = $v;
    }
    public function setGajiPokok(?float $v): void
    {
        $this->gajiPokok = $v;
    }
    public function setTunjangan(?float $v): void
    {
        $this->tunjangan = $v;
    }
    public function setKodeGolongan(?string $v): void
    {
        $this->kodeGolongan = $v;
    }

    public static function create(
        string $namaJabatan,
        string $jenis,
        ?int   $golonganId,
        string $keterangan = '',
        ?int   $userId = null
    ): self {
        $entity = new self();
        $entity->setNamaJabatan($namaJabatan);
        $entity->setJenis($jenis);
        $entity->setGolonganId($golonganId);
        $entity->setKeterangan($keterangan);
        $entity->markCreated($userId);
        return $entity;
    }

    public function update(
        string $namaJabatan,
        string $jenis,
        ?int   $golonganId,
        string $keterangan = '',
        ?int   $userId = null
    ): void {
        $this->setNamaJabatan($namaJabatan);
        $this->setJenis($jenis);
        $this->setGolonganId($golonganId);
        $this->setKeterangan($keterangan);
        $this->markUpdated($userId);
    }
}
