<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminLogin('../login.php');

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) {
    header('Location: index.php?err=' . urlencode('ID pendaftaran tidak valid.'));
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM Pendaftaran WHERE ID_Pendaftaran = :id");
    $stmt->execute([':id' => (int)$id]);
    header('Location: index.php?msg=' . urlencode('Data pendaftaran berhasil dihapus.'));
    exit;
} catch (PDOException $e) {
    header('Location: index.php?err=' . urlencode('Gagal menghapus data: ' . $e->getMessage()));
    exit;
}