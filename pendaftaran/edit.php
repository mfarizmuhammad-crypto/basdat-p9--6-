<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin('../login.php');

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) {
    header('Location: index.php?err=' . urlencode('ID pendaftaran tidak valid.'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM Pendaftaran WHERE ID_Pendaftaran = :id");
$stmt->execute([':id' => (int)$id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: index.php?err=' . urlencode('Data pendaftaran tidak ditemukan.'));
    exit;
}

$mahasiswaList = $pdo->query("SELECT NIM, Nama_Mahasiswa FROM Mahasiswa ORDER BY NIM")->fetchAll();
$kegiatanList  = $pdo->query("SELECT ID_Kegiatan, Nama_Kegiatan, Tanggal_Mulai FROM Kegiatan ORDER BY Tanggal_Mulai, Nama_Kegiatan")->fetchAll();
$allowedStatus = ['Pending', 'Diterima', 'Ditolak', 'Dibatalkan'];

$errors = [];
$nim = $_POST['nim'] ?? $data['nim'];
$idKegiatan = $_POST['id_kegiatan'] ?? $data['id_kegiatan'];
$tanggalDaftar = $_POST['tanggal_daftar'] ?? $data['tanggal_daftar'];
$statusPendaftaran = $_POST['status_pendaftaran'] ?? $data['status_pendaftaran'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nim === '' || $idKegiatan === '' || $tanggalDaftar === '') {
        $errors[] = 'Semua field bertanda * wajib diisi.';
    }
    if (!in_array($statusPendaftaran, $allowedStatus, true)) {
        $errors[] = 'Status pendaftaran tidak valid.';
    }

    if (!$errors) {
        try {
            $upd = $pdo->prepare("
                UPDATE Pendaftaran
                SET NIM = :nim,
                    ID_Kegiatan = :id_kegiatan,
                    Tanggal_Daftar = :tanggal_daftar,
                    Status_Pendaftaran = :status_pendaftaran
                WHERE ID_Pendaftaran = :id
            ");
            $upd->execute([
                ':nim' => $nim,
                ':id_kegiatan' => (int)$idKegiatan,
                ':tanggal_daftar' => $tanggalDaftar,
                ':status_pendaftaran' => $statusPendaftaran,
                ':id' => (int)$id,
            ]);
            header('Location: index.php?msg=' . urlencode('Data pendaftaran berhasil diperbarui.'));
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Gagal memperbarui data: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h2>Edit Pendaftaran #<?= e((string)$data['id_pendaftaran']) ?></h2>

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
            <label for="nim">Mahasiswa *</label>
            <select name="nim" id="nim" required>
                <?php foreach ($mahasiswaList as $m): ?>
                    <option value="<?= e($m['nim']) ?>" <?= $nim === $m['nim'] ? 'selected' : '' ?>>
                        <?= e($m['nim']) ?> — <?= e($m['nama_mahasiswa']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_kegiatan">Kegiatan *</label>
            <select name="id_kegiatan" id="id_kegiatan" required>
                <?php foreach ($kegiatanList as $k): ?>
                    <option value="<?= e((string)$k['id_kegiatan']) ?>" <?= (string)$idKegiatan === (string)$k['id_kegiatan'] ? 'selected' : '' ?>>
                        <?= e($k['nama_kegiatan']) ?> (<?= e($k['tanggal_mulai']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_daftar">Tanggal Daftar *</label>
            <input type="date" name="tanggal_daftar" id="tanggal_daftar" value="<?= e($tanggalDaftar) ?>" required>
        </div>

        <div class="form-group">
            <label for="status_pendaftaran">Status Pendaftaran *</label>
            <select name="status_pendaftaran" id="status_pendaftaran" required>
                <?php foreach ($allowedStatus as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusPendaftaran === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>