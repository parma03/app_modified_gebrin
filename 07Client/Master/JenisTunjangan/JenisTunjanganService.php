<?php

declare(strict_types=1);

namespace Client\Master\JenisTunjangan;

use Infrastructure\AppDbContext;
use Domain\Entities\Master\JenisTunjangan\JenisTunjanganEntity;

class JenisTunjanganService
{
    public function __construct(private AppDbContext $db) {}

    private function mapRow(array $row): JenisTunjanganEntity
    {
        $e = new JenisTunjanganEntity();
        $e->setId((int) $row['id']);
        $e->setKode($row['kode']);
        $e->setNama($row['nama']);
        $e->setIsActive((bool) $row['is_active']);
        $e->setCreatedAt($row['created_at'] ?? '');
        $e->setUpdatedAt($row['updated_at'] ?? '');
        return $e;
    }

    public function getAll(string $search = ''): array
    {
        $sql = "SELECT * FROM jenis_tunjangan WHERE 1";
        $params = [];
        if ($search) {
            $sql .= " AND (nama LIKE ? OR kode LIKE ?)";
            $params = ["%$search%", "%$search%"];
        }
        $sql .= " ORDER BY nama ASC";
        $rows = $this->db->fetchAll($sql, $params);
        return array_map(fn($r) => $this->mapRow($r), $rows);
    }

    public function getById(int $id): ?JenisTunjanganEntity
    {
        $row = $this->db->fetchOne("SELECT * FROM jenis_tunjangan WHERE id = ?", [$id]);
        return $row ? $this->mapRow($row) : null;
    }

    public function save(JenisTunjanganEntity $e): int
    {
        if ($e->isNew()) {
            $this->db->execute(
                "INSERT INTO jenis_tunjangan (kode, nama, is_active, created_at, updated_at, created_by, updated_by) VALUES (?,?,?,?,?,?,?)",
                [
                    $e->getKode(),
                    $e->getNama(),
                    $e->getIsActive() ? 1 : 0,
                    $e->getCreatedAt(),
                    $e->getUpdatedAt(),
                    $e->getCreatedBy(),
                    $e->getUpdatedBy()
                ]
            );
            return $this->db->lastInsertId();
        }

        $this->db->execute(
            "UPDATE jenis_tunjangan SET kode=?, nama=?, is_active=?, updated_at=?, updated_by=? WHERE id=?",
            [
                $e->getKode(),
                $e->getNama(),
                $e->getIsActive() ? 1 : 0,
                $e->getUpdatedAt(),
                $e->getUpdatedBy(),
                $e->getId()
            ]
        );
        return $e->getId();
    }

    public function delete(int $id, ?int $userId = null): bool
    {
        return $this->db->execute("DELETE FROM jenis_tunjangan WHERE id = ?", [$id]);
    }

    public function existsByKode(string $kode, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as cnt FROM jenis_tunjangan WHERE kode = ?";
        $params = [$kode];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        $row = $this->db->fetchOne($sql, $params);
        return ($row['cnt'] ?? 0) > 0;
    }
}
