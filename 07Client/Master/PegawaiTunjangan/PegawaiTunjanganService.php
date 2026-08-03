<?php

declare(strict_types=1);

namespace Client\Master\PegawaiTunjangan;

use Infrastructure\AppDbContext;
use Domain\Entities\Master\PegawaiTunjangan\PegawaiTunjanganEntity;

class PegawaiTunjanganService
{
    public function __construct(private AppDbContext $db) {}

    private function mapRow(array $row): PegawaiTunjanganEntity
    {
        $e = new PegawaiTunjanganEntity();
        $e->setId((int) $row['id']);
        $e->setUserId((int) $row['user_id']);
        $e->setJenisTunjanganId((int) $row['jenis_tunjangan_id']);
        $e->setNominal((float) $row['nominal']);
        $e->setKeterangan($row['keterangan'] ?? null);
        $e->setCreatedAt($row['created_at'] ?? '');
        $e->setUpdatedAt($row['updated_at'] ?? '');
        return $e;
    }

    public function getAll(string $search = ''): array
    {
        $sql = "SELECT pt.* FROM pegawai_tunjangan pt JOIN jenis_tunjangan jt ON jt.id = pt.jenis_tunjangan_id";
        $params = [];
        if ($search) {
            $sql .= " WHERE (jt.nama LIKE ? OR pt.keterangan LIKE ?)";
            $params = ["%$search%", "%$search%"];
        }
        $sql .= " ORDER BY pt.user_id ASC";
        $rows = $this->db->fetchAll($sql, $params);
        return array_map(fn($r) => $this->mapRow($r), $rows);
    }

    public function getById(int $id): ?PegawaiTunjanganEntity
    {
        $row = $this->db->fetchOne("SELECT * FROM pegawai_tunjangan WHERE id = ? AND is_deleted = 0", [$id]);
        return $row ? $this->mapRow($row) : null;
    }

    public function save(PegawaiTunjanganEntity $e): int
    {
        if ($e->isNew()) {
            $this->db->execute(
                "INSERT INTO pegawai_tunjangan (user_id, jenis_tunjangan_id, nominal, keterangan, is_deleted, created_at, updated_at, created_by, updated_by) VALUES (?,?,?,?,0,?,?,?,?)",
                [
                    $e->getUserId(),
                    $e->getJenisTunjanganId(),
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
            "UPDATE pegawai_tunjangan SET jenis_tunjangan_id=?, nominal=?, keterangan=?, updated_at=?, updated_by=? WHERE id=?",
            [
                $e->getJenisTunjanganId(),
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
        return $this->db->execute("UPDATE pegawai_tunjangan SET is_deleted=1, updated_at=NOW(), updated_by=? WHERE id=?", [$userId, $id]);
    }

    public function getTotalNominalByUser(int $userId): float
    {
        $row = $this->db->fetchOne("SELECT COALESCE(SUM(nominal),0) as total FROM pegawai_tunjangan WHERE user_id = ? AND is_deleted = 0", [$userId]);
        return (float) ($row['total'] ?? 0.0);
    }

    public function getByUser(int $userId): array
    {
        $sql = "SELECT pt.id, pt.jenis_tunjangan_id, jt.nama AS jenis_tunjangan, pt.nominal, pt.keterangan
                FROM pegawai_tunjangan pt
                JOIN jenis_tunjangan jt ON jt.id = pt.jenis_tunjangan_id
                WHERE pt.user_id = ? AND pt.is_deleted = 0
                ORDER BY pt.id ASC";

        return $this->db->fetchAll($sql, [$userId]);
    }
}
