<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin('../login.php');

$mahasiswaList = $pdo->query("SELECT NIM, Nama_Mahasiswa, Program_Studi, Angkatan FROM Mahasiswa ORDER BY NIM")->fetchAll();
$kegiatanList  = $pdo->query("SELECT ID_Kegiatan, Nama_Kegiatan, Tanggal_Mulai FROM Kegiatan ORDER BY Tanggal_Mulai, Nama_Kegiatan")->fetchAll();
$allowedStatus = ['Pending', 'Diterima', 'Ditolak', 'Dibatalkan'];

$errors = [];

$modeMahasiswa = $_POST['mode_mahasiswa'] ?? 'existing';

$nimExisting       = $_POST['nim_existing'] ?? '';
$idKegiatan        = $_POST['id_kegiatan'] ?? '';
$tanggalDaftar     = $_POST['tanggal_daftar'] ?? date('Y-m-d');
$statusPendaftaran = $_POST['status_pendaftaran'] ?? 'Pending';

$nimBaru           = trim($_POST['nim_baru'] ?? '');
$namaBaru          = trim($_POST['nama_baru'] ?? '');
$emailBaru         = trim($_POST['email_baru'] ?? '');
$prodiBaru         = trim($_POST['prodi_baru'] ?? '');
$angkatanBaru      = trim($_POST['angkatan_baru'] ?? '2025');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nimFinal = '';

    if ($modeMahasiswa === 'new') {
        if ($nimBaru === '') {
            $errors[] = 'NIM mahasiswa baru wajib diisi.';
        }
        if ($namaBaru === '') {
            $errors[] = 'Nama lengkap mahasiswa baru wajib diisi.';
        }
        if ($emailBaru === '' || !filter_var($emailBaru, FILTER_VALIDATE_EMAIL) || strpos($emailBaru, '.') === false) {
            $errors[] = 'Email mahasiswa baru wajib diisi dengan format valid (mengandung @ dan domain).';
        }
        if ($prodiBaru === '') {
            $errors[] = 'Program studi mahasiswa baru wajib diisi.';
        }
        if ($angkatanBaru === '' || !ctype_digit($angkatanBaru) || (int)$angkatanBaru < 2000) {
            $errors[] = 'Angkatan wajib diisi berupa tahun >= 2000.';
        }
        $nimFinal = $nimBaru;
    } else {
        if ($nimExisting === '') {
            $errors[] = 'Mahasiswa wajib dipilih.';
        }
        $nimFinal = $nimExisting;
    }

    if ($idKegiatan === '' || !ctype_digit((string)$idKegiatan)) {
        $errors[] = 'Kegiatan wajib dipilih.';
    }
    if ($tanggalDaftar === '') {
        $errors[] = 'Tanggal daftar wajib diisi.';
    }
    if (!in_array($statusPendaftaran, $allowedStatus, true)) {
        $errors[] = 'Status pendaftaran tidak valid.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            if ($modeMahasiswa === 'new') {
                $stmtMhs = $pdo->prepare("
                    INSERT INTO Mahasiswa (NIM, Nama_Mahasiswa, Email, Program_Studi, Angkatan)
                    VALUES (:nim, :nama, :email, :prodi, :angkatan)
                ");
                $stmtMhs->execute([
                    ':nim'      => $nimBaru,
                    ':nama'     => $namaBaru,
                    ':email'    => $emailBaru,
                    ':prodi'    => $prodiBaru,
                    ':angkatan' => (int)$angkatanBaru,
                ]);
            }

            $stmtDaf = $pdo->prepare("
                INSERT INTO Pendaftaran (NIM, ID_Kegiatan, Tanggal_Daftar, Status_Pendaftaran)
                VALUES (:nim, :id_kegiatan, :tanggal_daftar, :status_pendaftaran)
            ");
            $stmtDaf->execute([
                ':nim'                => $nimFinal,
                ':id_kegiatan'        => (int)$idKegiatan,
                ':tanggal_daftar'     => $tanggalDaftar,
                ':status_pendaftaran' => $statusPendaftaran,
            ]);

            $pdo->commit();

            $pesan = $modeMahasiswa === 'new'
                ? 'Mahasiswa baru (' . $nimFinal . ') berhasil ditambahkan dan didaftarkan ke kegiatan.'
                : 'Data pendaftaran berhasil ditambahkan.';

            header('Location: index.php?msg=' . urlencode($pesan));
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Gagal menyimpan data (cek apakah NIM/Email sudah terdaftar atau mahasiswa sudah mendaftar pada kegiatan yang sama): ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <h2>Tambah Pendaftaran Kegiatan</h2>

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
            <label>Sumber Data Mahasiswa *</label>
            <div style="display:flex;gap:20px;margin-top:6px;">
                <label style="font-weight:normal;display:inline-flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="radio" name="mode_mahasiswa" value="existing" style="width:auto;"
                        <?= $modeMahasiswa === 'existing' ? 'checked' : '' ?> onchange="toggleMahasiswaMode()">
                    Pilih Mahasiswa Terdaftar
                </label>
                <label style="font-weight:normal;display:inline-flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="radio" name="mode_mahasiswa" value="new" style="width:auto;"
                        <?= $modeMahasiswa === 'new' ? 'checked' : '' ?> onchange="toggleMahasiswaMode()">
                    + Tambah Orang / Mahasiswa Baru
                </label>
            </div>
        </div>

        <div id="box-existing" class="form-group">
            <label for="nim_existing">Mahasiswa Terdaftar *</label>
            <select name="nim_existing" id="nim_existing">
                <option value="">-- Pilih Mahasiswa --</option>
                <?php foreach ($mahasiswaList as $m): ?>
                    <option value="<?= e($m['nim']) ?>" <?= $nimExisting === $m['nim'] ? 'selected' : '' ?>>
                        <?= e($m['nim']) ?> — <?= e($m['nama_mahasiswa']) ?> (<?= e($m['program_studi']) ?> <?= e((string)$m['angkatan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="box-new" style="display:none;background:#f8fafc;border:1px solid #cbd5e1;border-radius:6px;padding:14px;margin-bottom:16px;">
            <h3 style="margin-top:0;font-size:16px;">Data Mahasiswa Baru</h3>

            <div class="form-group">
                <label for="nim_baru">NIM *</label>
                <input type="text" name="nim_baru" id="nim_baru" maxlength="15"
                    value="<?= e($nimBaru) ?>" placeholder="Contoh: M0405251099">
            </div>

            <div class="form-group">
                <label for="nama_baru">Nama Lengkap *</label>
                <input type="text" name="nama_baru" id="nama_baru" maxlength="100"
                    value="<?= e($namaBaru) ?>" placeholder="Contoh: Rina Kusuma">
            </div>

            <div class="form-group">
                <label for="email_baru">Email *</label>
                <input type="email" name="email_baru" id="email_baru" maxlength="254"
                    value="<?= e($emailBaru) ?>" placeholder="Contoh: rina.kusuma@example.com">
            </div>

            <div class="form-group">
                <label for="prodi_baru">Program Studi *</label>
                <input type="text" name="prodi_baru" id="prodi_baru" maxlength="100"
                    value="<?= e($prodiBaru) ?>" placeholder="Contoh: Kecerdasan Buatan">
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label for="angkatan_baru">Angkatan *</label>
                <input type="number" name="angkatan_baru" id="angkatan_baru" min="2000" max="2100"
                    value="<?= e($angkatanBaru) ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="id_kegiatan">Kegiatan *</label>
            <select name="id_kegiatan" id="id_kegiatan" required>
                <option value="">-- Pilih Kegiatan --</option>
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

        <button type="submit" class="btn btn-primary">Simpan Pendaftaran</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
function toggleMahasiswaMode() {
    const checked = document.querySelector('input[name="mode_mahasiswa"]:checked');
    const isNew = checked && checked.value === 'new';
    document.getElementById('box-existing').style.display = isNew ? 'none' : 'block';
    document.getElementById('box-new').style.display = isNew ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleMahasiswaMode);
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>