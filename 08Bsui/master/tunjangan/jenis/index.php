<?php
$title = 'Jenis Tunjangan';
$pageTitle = 'Master Jenis Tunjangan';
$breadcrumbs = ['Master Data', 'Tunjangan', 'Jenis Tunjangan'];

ob_start();
?>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible alert-auto-dismiss d-flex align-items-center gap-2">
        <?= htmlspecialchars($flash['msg']) ?>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-wallet2 me-2 text-primary"></i>Jenis Tunjangan</h4>
        <p>Kelola daftar jenis tunjangan yang dapat diberikan ke pegawai</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
        <i class="bi bi-plus-lg me-1"></i>Tambah Jenis
    </button>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Daftar Jenis Tunjangan</h5>
        <span class="badge bg-primary-subtle text-primary"><?= count($list) ?> jenis</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($list as $i => $j): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($j->getKode()) ?></span></td>
                                <td><?= htmlspecialchars($j->getNama()) ?></td>
                                <td><?= $j->getIsActive() ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editJenis(<?= $j->getId() ?>)"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteJenis(<?= $j->getId() ?>, '<?= htmlspecialchars($j->getNama()) ?>')"><i class="bi bi-trash"></i></button>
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
            <form method="POST" action="<?= base('/master/jenis_tunjangan/create') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jenis Tunjangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActiveCreate" checked>
                        <label class="form-check-label" for="isActiveCreate">Aktif</label>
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
            <form method="POST" action="<?= base('/master/jenis_tunjangan/update') ?>">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Jenis Tunjangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" id="editKode" class="form-control" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="editNama" class="form-control" required>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive">
                        <label class="form-check-label" for="editIsActive">Aktif</label>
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
            <form method="POST" action="<?= base('/master/jenis_tunjangan/delete') ?>">
                <input type="hidden" name="id" id="deleteId">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Hapus Jenis</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Hapus jenis <strong id="deleteNama"></strong>?</p>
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
    function editJenis(id) {
        fetch('<?= base('/master/jenis_tunjangan/get') ?>?id=' + id)
            .then(r => r.json())
            .then(d => {
                if (!d) return;
                document.getElementById('editId').value = d.id;
                document.getElementById('editKode').value = d.kode;
                document.getElementById('editNama').value = d.nama;
                document.getElementById('editIsActive').checked = d.is_active == 1 || d.is_active === true;
                new bootstrap.Modal(document.getElementById('modalEdit')).show();
            });
    }

    function deleteJenis(id, nama) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteNama').textContent = nama;
        new bootstrap.Modal(document.getElementById('modalDelete')).show();
    }
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/08Bsui/layouts/app.php';
?>