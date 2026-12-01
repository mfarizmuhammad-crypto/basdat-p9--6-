<?php
$baseUrl = '/sim_kema_crud'; // Sesuaikan jika folder berada di subdirektori berbeda
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-KEMA — Pendaftaran & Kehadiran</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
        body { margin: 0; background: #f4f6f9; color: #1f2937; }
        header { background: #0f3d68; color: #fff; padding: 16px 24px; }
        header h1 { margin: 0 0 8px; font-size: 20px; }
        nav a { color: #dbeafe; text-decoration: none; margin-right: 16px; font-weight: bold; font-size: 14px; }
        nav a:hover { color: #fff; text-decoration: underline; }
        main { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.08); margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; }
        th { background: #f9fafb; }
        .btn { display: inline-block; padding: 7px 12px; border-radius: 5px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }
        .btn-primary { background: #0f3d68; color: #fff; }
        .btn-edit { background: #d97706; color: #fff; }
        .btn-delete { background: #dc2626; color: #fff; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .form-group { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; max-width: 460px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 14px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        footer { text-align: center; color: #6b7280; font-size: 13px; padding: 24px 0; }
    </style>
</head>
<body>
<header>
    <h1>SIM-KEMA — Manajemen Pendaftaran & Kehadiran Kegiatan</h1>
    <nav>
        <a href="<?= e($baseUrl) ?>/index.php">Beranda</a>
        <a href="<?= e($baseUrl) ?>/pendaftaran/index.php">Data Pendaftaran</a>
        <a href="<?= e($baseUrl) ?>/kehadiran/index.php">Data Kehadiran</a>
        <a href="<?= e($baseUrl) ?>/logout.php" style="color:#fecaca;">Logout (<?= e($_SESSION['admin_username'] ?? 'admin') ?>)</a>
    </nav>
</header>
<main>