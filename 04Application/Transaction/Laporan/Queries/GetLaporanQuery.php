<?php

declare(strict_types=1);

namespace Application\Transaction\Laporan\Queries;

use Client\Transaction\Laporan\LaporanService;

class GetLaporanQuery
{
    public function __construct(private LaporanService $service) {}

    // ── Bulanan ──────────────────────────────────

    public function getLaporanGaji(string $periode, ?int $userId = null): array
    {
        return $this->service->getLaporanGaji($periode, $userId);
    }

    public function getLaporanAbsensi(string $periode, ?int $userId = null): array
    {
        return $this->service->getLaporanAbsensi($periode, $userId);
    }

    // ── Tahunan ──────────────────────────────────

    public function getLaporanGajiTahunan(string $tahun, ?int $userId = null): array
    {
        return $this->service->getLaporanGajiTahunan($tahun, $userId);
    }

    public function getLaporanAbsensiTahunan(string $tahun, ?int $userId = null): array
    {
        return $this->service->getLaporanAbsensiTahunan($tahun, $userId);
    }

    public function getRekapAbsensiTahunan(string $tahun, ?int $userId = null): array
    {
        return $this->service->getRekapAbsensiTahunan($tahun, $userId);
    }

    // ── Dashboard ────────────────────────────────

    public function getSummaryDashboard(): array
    {
        return $this->service->getSummaryDashboard();
    }
}
