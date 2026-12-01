<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin('../login.php');

$idPendaftaran = $_GET['id_pendaftaran'] ?? '';
$pertemuanKe   = $_GET['pertemuan_ke'] ?? '';

if (!ctype_digit((string)$idPendaftaran) || !ctype_digit((string)$pertemuanKe)) {
    header('Location: index.php?err=' . urlencode('Parameter kehadiran tidak valid.'));
    exit;
}

$stmt = $pdo->prepare("
    SELECT * FROM Kehadiran
    WHERE ID_Pendaftaran = :id_pendaftaran AND Pertemuan_Ke = :pertemuan_ke
");
$stmt->execute([
    ':id_pendaftaran' => (int)$idPendaftaran,
    ':pertemuan_ke' => (int)$pertemuanKe,
]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: index.php?err=' . urlencode('Data kehadiran tidak ditemukan.'));
    exit;
}

$allowedStatus = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
$errors = [];

$defaultDt = date('Y-m-d\TH:i', strtotime((string)$data['waktu_hadir']));
$waktuHadir = $_POST['waktu_hadir'] ?? $defaultDt;
$statusKehadiran = $_POST['status_kehadiran'] ?? $data['status_kehadiran'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($waktuHadir === '') {
        $errors[] = 'Waktu hadir wajib diisi.';
    }
    if (!in_array($statusKehadiran, $allowedStatus, true)) {
        $errors[] = 'Status kehadiran tidak valid.';
    }

    if (!$errors) {
        try {
            $waktuPg = str_replace('T', ' ', $waktuHadir);
            if (strlen($waktuPg) === 16) {
                $waktuPg .= ':00';
            }

            $upd = $pdo->prepare("
                UPDATE Kehadiran
                SET Waktu_Hadir = :waktu_hadir,
                    Status_Kehadiran = :status_kehadiran
                WHERE ID_Pendaftaran = :id_pendaftaran AND Pertemuan_Ke = :pertemuan_ke
            ");
            $upd->execute([
                ':waktu_hadir' => $waktuPg,
                ':status_kehadiran' => $statusKehadiran,
                ':id_pendaftaran' => (int)$idPendaftaran,
                ':pertemuan_ke' => (int)$pertemuanKe,
            ]);
            header('Location: index.php?msg=' . urlencode('Catatan kehadiran berhasil diperbarui.'));
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui kehadiran: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h2>Edit Kehadiran — Pendaftaran #<?= e((string)$idPendaftaran) ?>, Pertemuan Ke-<?= e((string)$pertemuanKe) ?></h2>

    <?php if ($errors): ?>
        <div class="alert-error">
            <ul style="margin:0;padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="waktu_hadir">Waktu Hadir *</label>
            <input type="datetime-local" name="waktu_hadir" id="waktu_hadir" value="<?= e($waktuHadir) ?>" required>
        </div>

        <div class="form-group">
            <label for="status_kehadiran">Status Kehadiran *</label>
            <select name="status_kehadiran" id="status_kehadiran" required>
                <?php foreach ($allowedStatus as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusKehadiran === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>