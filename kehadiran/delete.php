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

try {
    $stmt = $pdo->prepare("
        DELETE FROM Kehadiran
        WHERE ID_Pendaftaran = :id_pendaftaran AND Pertemuan_Ke = :pertemuan_ke
    ");
    $stmt->execute([
        ':id_pendaftaran' => (int)$idPendaftaran,
        ':pertemuan_ke' => (int)$pertemuanKe,
    ]);
    header('Location: index.php?msg=' . urlencode('Catatan kehadiran berhasil dihapus.'));
    exit;
} catch (PDOException $e) {
    header('Location: index.php?err=' . urlencode('Gagal menghapus kehadiran: ' . $e->getMessage()));
    exit;
}