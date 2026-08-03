<?php

declare(strict_types=1);

namespace Domain\Entities\Master\PegawaiRiwayatGolongan;

use Domain\Abstracts\AuditableEntity;

class PegawaiRiwayatGolonganEntity extends AuditableEntity
{
    private int $userId;
    private int $golonganId;
    private ?string $tanggalMulai = null;
    private ?string $tanggalSelesai = null;
    private ?string $keterangan = null;

    public function getUserId(): int
    {
        return $this->userId;
    }
    public function getGolonganId(): int
    {
        return $this->golonganId;
    }
    public function getTanggalMulai(): ?string
    {
        return $this->tanggalMulai;
    }
    public function getTanggalSelesai(): ?string
    {
        return $this->tanggalSelesai;
    }
    public function getKeterangan(): ?string
    {
        return $this->keterangan;
    }

    public function setUserId(int $v): void
    {
        $this->userId = $v;
    }
    public function setGolonganId(int $v): void
    {
        $this->golonganId = $v;
    }
    public function setTanggalMulai(?string $v): void
    {
        $this->tanggalMulai = $v;
    }
    public function setTanggalSelesai(?string $v): void
    {
        $this->tanggalSelesai = $v;
    }
    public function setKeterangan(?string $v): void
    {
        $this->keterangan = $v;
    }

    public static function create(int $userId, int $golonganId, ?string $tanggalMulai = null, ?string $tanggalSelesai = null, ?string $keterangan = null, ?int $createdBy = null): self
    {
        $e = new self();
        $e->setUserId($userId);
        $e->setGolonganId($golonganId);
        $e->setTanggalMulai($tanggalMulai);
        $e->setTanggalSelesai($tanggalSelesai);
        $e->setKeterangan($keterangan);
        $e->markCreated($createdBy);
        return $e;
    }

    public function update(int $golonganId, ?string $tanggalMulai, ?string $tanggalSelesai, ?string $keterangan, ?int $updatedBy = null): void
    {
        $this->setGolonganId($golonganId);
        $this->setTanggalMulai($tanggalMulai);
        $this->setTanggalSelesai($tanggalSelesai);
        $this->setKeterangan($keterangan);
        $this->markUpdated($updatedBy);
    }
}
