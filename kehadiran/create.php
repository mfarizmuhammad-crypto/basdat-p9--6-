<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin('../login.php');

$pendaftaranList = $pdo->query("
    SELECT p.ID_Pendaftaran, m.NIM, m.Nama_Mahasiswa, k.Nama_Kegiatan
    FROM Pendaftaran p
    JOIN Mahasiswa m ON p.NIM = m.NIM
    JOIN Kegiatan k ON p.ID_Kegiatan = k.ID_Kegiatan
    ORDER BY p.ID_Pendaftaran DESC
")->fetchAll();

$allowedStatus = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
$errors = [];

$idPendaftaran = $_POST['id_pendaftaran'] ?? '';
$pertemuanKe = $_POST['pertemuan_ke'] ?? '1';
$waktuHadir = $_POST['waktu_hadir'] ?? date('Y-m-d\TH:i');
$statusKehadiran = $_POST['status_kehadiran'] ?? 'Hadir';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($idPendaftaran === '' || !ctype_digit((string)$idPendaftaran)) {
        $errors[] = 'Data pendaftaran wajib dipilih.';
    }
    if ($pertemuanKe === '' || !ctype_digit((string)$pertemuanKe) || (int)$pertemuanKe <= 0) {
        $errors[] = 'Pertemuan ke- harus berupa bilangan bulat positif (> 0).';
    }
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

            $stmt = $pdo->prepare("
                INSERT INTO Kehadiran (ID_Pendaftaran, Pertemuan_Ke, Waktu_Hadir, Status_Kehadiran)
                VALUES (:id_pendaftaran, :pertemuan_ke, :waktu_hadir, :status_kehadiran)
            ");
            $stmt->execute([
                ':id_pendaftaran' => (int)$idPendaftaran,
                ':pertemuan_ke' => (int)$pertemuanKe,
                ':waktu_hadir' => $waktuPg,
                ':status_kehadiran' => $statusKehadiran,
            ]);
            header('Location: index.php?msg=' . urlencode('Catatan kehadiran berhasil disimpan.'));
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan kehadiran (cek apakah pertemuan ke- sudah tercatat untuk pendaftaran ini): ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h2>Catat Kehadiran Peserta</h2>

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
            <label for="id_pendaftaran">Peserta & Kegiatan (ID Pendaftaran) *</label>
            <select name="id_pendaftaran" id="id_pendaftaran" required>
                <option value="">-- Pilih Pendaftaran --</option>
                <?php foreach ($pendaftaranList as $p): ?>
                    <option value="<?= e((string)$p['id_pendaftaran']) ?>" <?= (string)$idPendaftaran === (string)$p['id_pendaftaran'] ? 'selected' : '' ?>>
                        #<?= e((string)$p['id_pendaftaran']) ?> — <?= e($p['nim']) ?> <?= e($p['nama_mahasiswa']) ?> (<?= e($p['nama_kegiatan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="pertemuan_ke">Pertemuan Ke- *</label>
            <input type="number" name="pertemuan_ke" id="pertemuan_ke" min="1" value="<?= e((string)$pertemuanKe) ?>" required>
        </div>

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

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>