<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin('../login.php');
require_once __DIR__ . '/../layout/header.php';

$sql = "
    SELECT
        h.ID_Pendaftaran,
        h.Pertemuan_Ke,
        h.Waktu_Hadir,
        h.Status_Kehadiran,
        m.NIM,
        m.Nama_Mahasiswa,
        k.Nama_Kegiatan
    FROM Kehadiran h
    JOIN Pendaftaran p ON h.ID_Pendaftaran = p.ID_Pendaftaran
    JOIN Mahasiswa m ON p.NIM = m.NIM
    JOIN Kegiatan k ON p.ID_Kegiatan = k.ID_Kegiatan
    ORDER BY h.Waktu_Hadir DESC, h.ID_Pendaftaran ASC, h.Pertemuan_Ke ASC
";
$rows = $pdo->query($sql)->fetchAll();
?>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <h2 style="margin:0;">Daftar Kehadiran Peserta</h2>
        <a class="btn btn-primary" href="create.php">+ Catat Kehadiran</a>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert-success" style="margin-top:14px;"><?= e($_GET['msg']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['err'])): ?>
        <div class="alert-error" style="margin-top:14px;"><?= e($_GET['err']) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID Daftar</th>
                <th>Mahasiswa</th>
                <th>Kegiatan</th>
                <th>Pertemuan Ke-</th>
                <th>Waktu Hadir</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="7">Belum ada catatan kehadiran.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <?php
                        $idp = (string)$r['id_pendaftaran'];
                        $prt = (string)$r['pertemuan_ke'];
                    ?>
                    <tr>
                        <td><?= e($idp) ?></td>
                        <td><?= e($r['nim']) ?> — <?= e($r['nama_mahasiswa']) ?></td>
                        <td><?= e($r['nama_kegiatan']) ?></td>
                        <td><?= e($prt) ?></td>
                        <td><?= e($r['waktu_hadir']) ?></td>
                        <td><?= e($r['status_kehadiran']) ?></td>
                        <td>
                            <a class="btn btn-edit"
                               href="edit.php?id_pendaftaran=<?= urlencode($idp) ?>&pertemuan_ke=<?= urlencode($prt) ?>">
                               Edit
                            </a>
                            <a class="btn btn-delete"
                               href="delete.php?id_pendaftaran=<?= urlencode($idp) ?>&pertemuan_ke=<?= urlencode($prt) ?>"
                               onclick="return confirm('Yakin ingin menghapus kehadiran pertemuan ke-<?= e($prt) ?> untuk pendaftaran #<?= e($idp) ?>?');">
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