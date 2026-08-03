<?php

declare(strict_types=1);

namespace Client\Master\PegawaiPotongan;

use Infrastructure\AppDbContext;
use Domain\Entities\Master\PegawaiPotongan\PegawaiPotonganEntity;

class PegawaiPotonganService
{
    public function __construct(private AppDbContext $db) {}

    private function mapRow(array $row): PegawaiPotonganEntity
    {
        $e = new PegawaiPotonganEntity();
        $e->setId((int) $row['id']);
        $e->setUserId((int) $row['user_id']);
        $e->setJenisPotonganId((int) $row['jenis_potongan_id']);
        $e->setNominal((float) $row['nominal']);
        $e->setKeterangan($row['keterangan'] ?? null);
        $e->setCreatedAt($row['created_at'] ?? '');
        $e->setUpdatedAt($row['updated_at'] ?? '');
        return $e;
    }

    public function getAll(string $search = ''): array
    {
        $sql = "SELECT pp.* FROM pegawai_potongan pp JOIN jenis_potongan jp ON jp.id = pp.jenis_potongan_id";
        $params = [];
        if ($search) {
            $sql .= " WHERE (jp.nama LIKE ? OR pp.keterangan LIKE ? )";
            $params = ["%$search%", "%$search%"];
        }
        $sql .= " ORDER BY pp.user_id ASC";
        $rows = $this->db->fetchAll($sql, $params);
        return array_map(fn($r) => $this->mapRow($r), $rows);
    }

    public function getById(int $id): ?PegawaiPotonganEntity
    {
        $row = $this->db->fetchOne("SELECT * FROM pegawai_potongan WHERE id = ? AND is_deleted = 0", [$id]);
        return $row ? $this->mapRow($row) : null;
    }

    public function save(PegawaiPotonganEntity $e): int
    {
        if ($e->isNew()) {
            $this->db->execute(
                "INSERT INTO pegawai_potongan (user_id, jenis_potongan_id, nominal, keterangan, is_deleted, created_at, updated_at, created_by, updated_by) VALUES (?,?,?,?,0,?,?,?,?)",
                [
                    $e->getUserId(),
                    $e->getJenisPotonganId(),
                    $e->getNominal(),
                    $e->getKeterangan(),
                    $e->getCreatedAt(),
                    $e->getUpdatedAt(),
                    $e->getCreatedBy(),
                    $e->getUpdatedBy()
                ]
            );
            return $this->db->lastInsertId();
        }

        $this->db->execute(
            "UPDATE pegawai_potongan SET jenis_potongan_id=?, nominal=?, keterangan=?, updated_at=?, updated_by=? WHERE id=?",
            [
                $e->getJenisPotonganId(),
                $e->getNominal(),
                $e->getKeterangan(),
                $e->getUpdatedAt(),
                $e->getUpdatedBy(),
                $e->getId()
            ]
        );
        return $e->getId();
    }

    public function delete(int $id, ?int $userId = null): bool
    {
        return $this->db->execute("UPDATE pegawai_potongan SET is_deleted=1, updated_at=NOW(), updated_by=? WHERE id=?", [$userId, $id]);
    }

    public function getTotalNominalByUser(int $userId): float
    {
        $row = $this->db->fetchOne("SELECT COALESCE(SUM(nominal),0) as total FROM pegawai_potongan WHERE user_id = ? AND is_deleted = 0", [$userId]);
        return (float) ($row['total'] ?? 0.0);
    }

    public function getByUser(int $userId): array
    {
        $sql = "SELECT pp.id, pp.jenis_potongan_id, jp.nama AS jenis_potongan, pp.nominal, pp.keterangan
                FROM pegawai_potongan pp
                JOIN jenis_potongan jp ON jp.id = pp.jenis_potongan_id
                WHERE pp.user_id = ? AND pp.is_deleted = 0
                ORDER BY pp.id ASC";

        return $this->db->fetchAll($sql, [$userId]);
    }
}
