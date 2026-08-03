<?php

declare(strict_types=1);

namespace Domain\Entities\Master\User;

use Domain\Abstracts\AuditableEntity;
use Base\User\Enums\Role;

class UserEntity extends AuditableEntity
{
    private string  $nama         = '';
    private string  $username     = '';
    private string  $password     = '';
    private string  $email        = '';
    private string  $nip          = '';
    private string  $noTelp       = '';
    private string  $alamat       = '';
    private string  $role         = '';
    private ?int    $jabatanId    = null;
    private ?int    $jabatanGolonganId = null;
    private float   $gajiPokok    = 0;
    private string  $jenisKelamin = '';
    private ?string $foto         = null;
    private bool    $isActive     = true;
    private string  $statusPernikahan = 'belum';
    private int     $jumlahAnak       = 0;

    // Join fields
    private ?string $namaJabatan  = null;
    private ?string $namaGolongan = null;
    private ?float  $tunjangan    = null;
    private ?string $kodeGolongan = null;

    public function getNama(): string
    {
        return $this->nama;
    }
    public function getUsername(): string
    {
        return $this->username;
    }
    public function getPassword(): string
    {
        return $this->password;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getNip(): string
    {
        return $this->nip;
    }
    public function getNoTelp(): string
    {
        return $this->noTelp;
    }
    public function getAlamat(): string
    {
        return $this->alamat;
    }
    public function getRole(): string
    {
        return $this->role;
    }
    public function getJabatanId(): ?int
    {
        return $this->jabatanId;
    }
    public function getGajiPokok(): float
    {
        return $this->gajiPokok;
    }
    public function getJenisKelamin(): string
    {
        return $this->jenisKelamin;
    }
    public function getJabatanGolonganId(): ?int
    {
        return $this->jabatanGolonganId;
    }
    public function getFoto(): ?string
    {
        return $this->foto;
    }
    public function getIsActive(): bool
    {
        return $this->isActive;
    }
    public function getStatusPernikahan(): string
    {
        return $this->statusPernikahan;
    }
    public function getJumlahAnak(): int
    {
        return $this->jumlahAnak;
    }
    public function getNamaJabatan(): ?string
    {
        return $this->namaJabatan;
    }
    public function getNamaGolongan(): ?string
    {
        return $this->namaGolongan;
    }
    public function getTunjangan(): ?float
    {
        return $this->tunjangan;
    }
    public function getKodeGolongan(): ?string
    {
        return $this->kodeGolongan;
    }

    public function setNama(string $v): void
    {
        $this->nama = $v;
    }
    public function setUsername(string $v): void
    {
        $this->username = $v;
    }
    public function setPassword(string $v): void
    {
        $this->password = $v;
    }
    public function setEmail(string $v): void
    {
        $this->email = $v;
    }
    public function setNip(string $v): void
    {
        $this->nip = $v;
    }
    public function setNoTelp(string $v): void
    {
        $this->noTelp = $v;
    }
    public function setAlamat(string $v): void
    {
        $this->alamat = $v;
    }
    public function setRole(string $v): void
    {
        $this->role = $v;
    }
    public function setJabatanId(?int $v): void
    {
        $this->jabatanId = $v;
    }
    public function setJabatanGolonganId(?int $v): void
    {
        $this->jabatanGolonganId = $v;
    }
    public function setGajiPokok(float $v): void
    {
        $this->gajiPokok = $v;
    }
    public function setJenisKelamin(string $v): void
    {
        $this->jenisKelamin = $v;
    }
    public function setFoto(?string $v): void
    {
        $this->foto = $v;
    }
    public function setIsActive(bool $v): void
    {
        $this->isActive = $v;
    }
    public function setStatusPernikahan(string $v): void
    {
        $this->statusPernikahan = $v;
    }
    public function setJumlahAnak(int $v): void
    {
        $this->jumlahAnak = $v;
    }
    public function setNamaJabatan(?string $v): void
    {
        $this->namaJabatan = $v;
    }
    public function setNamaGolongan(?string $v): void
    {
        $this->namaGolongan = $v;
    }
    public function setTunjangan(?float $v): void
    {
        $this->tunjangan = $v;
    }
    public function setKodeGolongan(?string $v): void
    {
        $this->kodeGolongan = $v;
    }

    public function getRoleEnum(): Role
    {
        return Role::from($this->role);
    }

    public function verifyPassword(string $plain): bool
    {
        return password_verify($plain, $this->password);
    }

    public function hashPassword(string $plain): void
    {
        $this->password = password_hash($plain, PASSWORD_BCRYPT);
    }

    public static function create(
        string  $nama,
        string  $username,
        string  $plainPassword,
        string  $email,
        string  $nip,
        string  $role,
        ?int    $jabatanId,
        float   $gajiPokok,
        string  $jenisKelamin,
        string  $noTelp = '',
        string  $alamat = '',
        ?int    $createdBy = null
    ): self {
        $entity = new self();
        $entity->setNama($nama);
        $entity->setUsername($username);
        $entity->hashPassword($plainPassword);
        $entity->setEmail($email);
        $entity->setNip($nip);
        $entity->setRole($role);
        $entity->setJabatanId($jabatanId);
        $entity->setGajiPokok($gajiPokok);
        $entity->setJenisKelamin($jenisKelamin);
        $entity->setNoTelp($noTelp);
        $entity->setAlamat($alamat);
        $entity->markCreated($createdBy);
        return $entity;
    }

    public function update(
        string $nama,
        string $email,
        string $nip,
        string $noTelp,
        string $alamat,
        string $role,
        ?int $jabatanId,
        float $gajiPokok,
        string $jenisKelamin,
        bool $isActive,
        string $plainPassword = '',
        ?int $updatedBy = null
    ): void {
        $this->setNama($nama);
        $this->setEmail($email);
        $this->setNip($nip);
        $this->setNoTelp($noTelp);
        $this->setAlamat($alamat);
        $this->setRole($role);
        $this->setJabatanId($jabatanId);
        $this->setGajiPokok($gajiPokok);
        $this->setJenisKelamin($jenisKelamin);
        $this->setIsActive($isActive);

        // Only update password if a new one is provided
        if (!empty($plainPassword)) {
            $this->hashPassword($plainPassword);
        }

        $this->markUpdated($updatedBy);
    }
}
