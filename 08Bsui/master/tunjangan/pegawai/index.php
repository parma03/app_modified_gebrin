<?php
$title = 'Tunjangan Pegawai';
$pageTitle = 'Master Tunjangan Pegawai';
$breadcrumbs = ['Master Data', 'Tunjangan', 'Pegawai'];

ob_start();

// Build lookup maps for display
$userMap = [];
foreach ($users as $u) {
    $userMap[$u->getId()] = $u->getNama();
}
$jenisMap = [];
foreach ($jenis as $j) {
    $jenisMap[$j->getId()] = $j->getNama();
}

?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible alert-auto-dismiss d-flex align-items-center gap-2">
        <?= htmlspecialchars($flash['msg']) ?>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-people me-2 text-primary"></i>Tunjangan Pegawai</h4>
        <p>Atur tunjangan yang diberikan kepada pegawai</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
        <i class="bi bi-plus-lg me-1"></i>Tambah Tunjangan
    </button>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Daftar Tunjangan Pegawai</h5>
        <span class="badge bg-primary-subtle text-primary"><?= count($list) ?> item</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Pegawai</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                        <th style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($list as $i => $p): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($userMap[$p->getUserId()] ?? ('ID:' . $p->getUserId())) ?></td>
                                <td><?= htmlspecialchars($jenisMap[$p->getJenisTunjanganId()] ?? ('ID:' . $p->getJenisTunjanganId())) ?></td>
                                <td class="text-success fw-600">Rp <?= number_format($p->getNominal(), 2, ',', '.') ?></td>
                                <td><?= htmlspecialchars($p->getKeterangan() ?? '-') ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editPegawai(<?= $p->getId() ?>)"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deletePegawai(<?= $p->getId() ?>)"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL CREATE -->
<div class="modal fade" id="modalCreate" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= base('/master/pegawai_tunjangan/create') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tunjangan Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pegawai <span class="text-danger">*</span></label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- pilih pegawai --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= $u->getId() ?>"><?= htmlspecialchars($u->getNama()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Tunjangan <span class="text-danger">*</span></label>
                        <select name="jenis_tunjangan_id" class="form-select" required>
                            <option value="">-- pilih jenis --</option>
                            <?php foreach ($jenis as $j): ?>
                                <option value="<?= $j->getId() ?>"><?= htmlspecialchars($j->getNama()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="nominal" class="form-control" min="0" step="0.01" value="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= base('/master/pegawai_tunjangan/update') ?>">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Tunjangan Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jenis Tunjangan <span class="text-danger">*</span></label>
                        <select name="jenis_tunjangan_id" id="editJenis" class="form-select" required>
                            <?php foreach ($jenis as $j): ?>
                                <option value="<?= $j->getId() ?>"><?= htmlspecialchars($j->getNama()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="nominal" id="editNominal" class="form-control" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="editKeterangan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DELETE -->
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form method="POST" action="<?= base('/master/pegawai_tunjangan/delete') ?>">
                <input type="hidden" name="id" id="deleteId">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Hapus data tunjangan ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editPegawai(id) {
        fetch('<?= base('/master/pegawai_tunjangan/get') ?>?id=' + id)
            .then(r => r.json())
            .then(d => {
                if (!d) return;
                document.getElementById('editId').value = d.id;
                document.getElementById('editJenis').value = d.jenis_tunjangan_id;
                document.getElementById('editNominal').value = d.nominal;
                document.getElementById('editKeterangan').value = d.keterangan || '';
                new bootstrap.Modal(document.getElementById('modalEdit')).show();
            });
    }

    function deletePegawai(id) {
        document.getElementById('deleteId').value = id;
        new bootstrap.Modal(document.getElementById('modalDelete')).show();
    }
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/08Bsui/layouts/app.php';
?>