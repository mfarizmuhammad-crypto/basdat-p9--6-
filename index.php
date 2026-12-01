<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';
requireAdminLogin('login.php');
require_once __DIR__ . '/layout/header.php';

$totalPendaftaran = (int)$pdo->query("SELECT COUNT(*) FROM Pendaftaran")->fetchColumn();
$totalDiterima    = (int)$pdo->query("SELECT COUNT(*) FROM Pendaftaran WHERE Status_Pendaftaran = 'Diterima'")->fetchColumn();
$totalKehadiran   = (int)$pdo->query("SELECT COUNT(*) FROM Kehadiran")->fetchColumn();
$totalHadir       = (int)$pdo->query("SELECT COUNT(*) FROM Kehadiran WHERE Status_Kehadiran = 'Hadir'")->fetchColumn();
?>

<div class="card">
    <h2>Proses Bisnis Utama: Pendaftaran & Kehadiran Peserta</h2>
    <p>
        Aplikasi ini mengelola pendaftaran mahasiswa pada kegiatan kemahasiswaan (<code>Pendaftaran</code>)
        serta pencatatan kehadiran peserta per pertemuan (<code>Kehadiran</code>) yang terhubung ke data
        <code>Mahasiswa</code> dan <code>Kegiatan</code>.
    </p>
    <div class="grid">
        <div class="card">
            <h3>Total Pendaftaran</h3>
            <p style="font-size:24px;font-weight:bold;margin:0;"><?= $totalPendaftaran ?></p>
        </div>
        <div class="card">
            <h3>Pendaftaran Diterima</h3>
            <p style="font-size:24px;font-weight:bold;margin:0;"><?= $totalDiterima ?></p>
        </div>
        <div class="card">
            <h3>Catatan Kehadiran</h3>
            <p style="font-size:24px;font-weight:bold;margin:0;"><?= $totalKehadiran ?></p>
        </div>
        <div class="card">
            <h3>Status Hadir</h3>
            <p style="font-size:24px;font-weight:bold;margin:0;"><?= $totalHadir ?></p>
        </div>
    </div>
    <div style="margin-top:16px;">
        <a class="btn btn-primary" href="<?= e($baseUrl) ?>/pendaftaran/index.php">Kelola Pendaftaran</a>
        <a class="btn btn-secondary" href="<?= e($baseUrl) ?>/kehadiran/index.php">Kelola Kehadiran</a>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>