<?php

declare(strict_types=1);

namespace Application\Transaction\Penggajian\Commands\Create;

use Shared\Transaction\Penggajian\Commands\Create\CreatePenggajianRequest;
use Shared\Transaction\Penggajian\Commands\Create\CreatePenggajianResponse;
use Client\Transaction\Penggajian\PenggajianService;
use Client\Transaction\Absensi\AbsensiService;
use Client\Master\PegawaiTunjangan\PegawaiTunjanganService;
use Client\Master\PegawaiPotongan\PegawaiPotonganService;
use Domain\Entities\Transaction\Penggajian\PenggajianEntity;

class CreatePenggajianCommand
{
    public function __construct(
        private PenggajianService $service,
        private AbsensiService    $absensiService,
        private PegawaiTunjanganService $pegawaiTunjanganService,
        private PegawaiPotonganService $pegawaiPotonganService,
    ) {}
    public function execute(CreatePenggajianRequest $req): CreatePenggajianResponse
    {
        if ($this->service->existsByUserPeriode($req->userId, $req->periode)) {
            return new CreatePenggajianResponse(false, 'Data gaji periode ini sudah ada.');
        }
        $summary       = $this->absensiService->getSummaryByUserPeriode($req->userId, $req->periode);
        $salaryData    = $this->service->getUserSalaryData($req->userId);
        $gajiPokok     = $req->gajiPokok > 0 ? $req->gajiPokok : (float)($salaryData['gaji_pokok'] ?? 0);
        $baseTunjangan = $req->tunjangan > 0 ? $req->tunjangan : (float)($salaryData['tunjangan'] ?? 0);
        $potonganAbsensi = $req->potonganAbsensi > 0 ? $req->potonganAbsensi : (float)($summary['total_potongan'] ?? 0);
        $tunjanganAuto = (float) $this->pegawaiTunjanganService->getTotalNominalByUser($req->userId);
        $tunjangan = $baseTunjangan + $tunjanganAuto;
        $potonganPegawai = (float) $this->pegawaiPotonganService->getTotalNominalByUser($req->userId);
        $potonganLainManual = (float) $req->potonganLain;
        $total         = $gajiPokok + $tunjangan - $potonganAbsensi - $potonganPegawai - $potonganLainManual;
        $entity = PenggajianEntity::create(
            $req->userId,
            $req->periode,
            $gajiPokok,
            $tunjangan,
            $potonganAbsensi,
            $potonganPegawai,
            $potonganLainManual,
            $req->keterangan,
            $req->actorId
        );
        $id = $this->service->createFromIntegration($entity);
        return new CreatePenggajianResponse(true, 'Penggajian berhasil dibuat.', $id);
    }
}
