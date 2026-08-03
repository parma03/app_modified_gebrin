<?php

declare(strict_types=1);

namespace Domain\Entities\Master\PegawaiRiwayatPendidikan;

use Domain\Abstracts\AuditableEntity;

class PegawaiRiwayatPendidikanEntity extends AuditableEntity
{
    private int $userId;
    private ?string $jenjang = null;
    private ?string $namaInstitusi = null;
    private ?string $jurusan = null;
    private ?int $tahunLulus = null;
    private ?string $keterangan = null;

    public function getUserId(): int
    {
        return $this->userId;
    }
    public function getJenjang(): ?string
    {
        return $this->jenjang;
    }
    public function getNamaInstitusi(): ?string
    {
        return $this->namaInstitusi;
    }
    public function getJurusan(): ?string
    {
        return $this->jurusan;
    }
    public function getTahunLulus(): ?int
    {
        return $this->tahunLulus;
    }
    public function getKeterangan(): ?string
    {
        return $this->keterangan;
    }

    public function setUserId(int $v): void
    {
        $this->userId = $v;
    }
    public function setJenjang(?string $v): void
    {
        $this->jenjang = $v;
    }
    public function setNamaInstitusi(?string $v): void
    {
        $this->namaInstitusi = $v;
    }
    public function setJurusan(?string $v): void
    {
        $this->jurusan = $v;
    }
    public function setTahunLulus(?int $v): void
    {
        $this->tahunLulus = $v;
    }
    public function setKeterangan(?string $v): void
    {
        $this->keterangan = $v;
    }

    public static function create(int $userId, ?string $jenjang = null, ?string $namaInstitusi = null, ?string $jurusan = null, ?int $tahunLulus = null, ?string $keterangan = null, ?int $createdBy = null): self
    {
        $e = new self();
        $e->setUserId($userId);
        $e->setJenjang($jenjang);
        $e->setNamaInstitusi($namaInstitusi);
        $e->setJurusan($jurusan);
        $e->setTahunLulus($tahunLulus);
        $e->setKeterangan($keterangan);
        $e->markCreated($createdBy);
        return $e;
    }

    public function update(?string $jenjang, ?string $namaInstitusi, ?string $jurusan, ?int $tahunLulus, ?string $keterangan, ?int $updatedBy = null): void
    {
        $this->setJenjang($jenjang);
        $this->setNamaInstitusi($namaInstitusi);
        $this->setJurusan($jurusan);
        $this->setTahunLulus($tahunLulus);
        $this->setKeterangan($keterangan);
        $this->markUpdated($updatedBy);
    }
}
