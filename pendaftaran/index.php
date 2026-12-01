<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin('../login.php');
require_once __DIR__ . '/../layout/header.php';

$statusFilter = $_GET['status'] ?? '';
$allowedStatus = ['Pending', 'Diterima', 'Ditolak', 'Dibatalkan'];

$sql = "
    SELECT
        p.ID_Pendaftaran,
        p.NIM,
        m.Nama_Mahasiswa,
        m.Program_Studi,
        p.ID_Kegiatan,
        k.Nama_Kegiatan,
        k.Tanggal_Mulai,
        p.Tanggal_Daftar,
        p.Status_Pendaftaran
    FROM Pendaftaran p
    JOIN Mahasiswa m ON p.NIM = m.NIM
    JOIN Kegiatan k ON p.ID_Kegiatan = k.ID_Kegiatan
";

$params = [];
if (in_array($statusFilter, $allowedStatus, true)) {
    $sql .= " WHERE p.Status_Pendaftaran = :status";
    $params[':status'] = $statusFilter;
}
$sql .= " ORDER BY p.ID_Pendaftaran DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <h2 style="margin:0;">Daftar Pendaftaran Kegiatan</h2>
        <a class="btn btn-primary" href="create.php">+ Tambah Pendaftaran</a>
    </div>

    <form method="GET" style="margin-top:14px;display:flex;gap:8px;align-items:center;">
        <label for="status" style="margin:0;">Filter Status:</label>
        <select name="status" id="status" style="max-width:200px;">
            <option value="">Semua Status</option>
            <?php foreach ($allowedStatus as $st): ?>
                <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Terapkan</button>
    </form>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert-success" style="margin-top:14px;"><?= e($_GET['msg']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['err'])): ?>
        <div class="alert-error" style="margin-top:14px;"><?= e($_GET['err']) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Kegiatan</th>
                <th>Tanggal Daftar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="7">Belum ada data pendaftaran.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= e((string)$r['id_pendaftaran']) ?></td>
                        <td><?= e($r['nim']) ?></td>
                        <td><?= e($r['nama_mahasiswa']) ?></td>
                        <td><?= e($r['nama_kegiatan']) ?></td>
                        <td><?= e($r['tanggal_daftar']) ?></td>
                        <td><?= e($r['status_pendaftaran']) ?></td>
                        <td>
                            <a class="btn btn-edit" href="edit.php?id=<?= e((string)$r['id_pendaftaran']) ?>">Edit</a>
                            <a class="btn btn-delete"
                               href="delete.php?id=<?= e((string)$r['id_pendaftaran']) ?>"
                               onclick="return confirm('Yakin ingin menghapus pendaftaran ID <?= e((string)$r['id_pendaftaran']) ?>?');">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>