<?php
// KERANGKA ATAS (dipakai semua halaman setelah login):
// cek session, koneksi database, lalu menampilkan navbar + sidebar AdminLTE.
ob_start();
error_reporting(0);
session_start();
date_default_timezone_set("asia/jakarta");

// belum login -> kembali ke halaman login
if (!isset($_SESSION['login'])) {
  header("location: ../index.php");
  exit;
}

require_once '../config.php';
$db = new Database();

$menu = basename($_SERVER['SCRIPT_NAME'], '.php'); // untuk menandai menu aktif
function aktif($nama)
{
  global $menu;
  return $menu == $nama ? 'active' : '';
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= h($judul) ?> | Donasi Panti Asuhan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="../assets/css/adminlte.min.css" />
    <style>
      @media print { .app-sidebar, .app-header, .app-footer, .no-print { display: none !important; } .app-main { margin: 0 !important; } }
    </style>
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

      <!-- NAVBAR -->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><span class="nav-link"><i class="bi bi-person-circle"></i> <?= h($_SESSION['nama']) ?></span></li>
            <li class="nav-item"><a class="nav-link" href="../logout.php">Keluar</a></li>
          </ul>
        </div>
      </nav>

      <!-- SIDEBAR -->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="dashboard.php" class="brand-link"><span class="brand-text fw-light">Donasi Panti Asuhan</span></a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column">
              <li class="nav-item"><a href="dashboard.php" class="nav-link <?= aktif('dashboard') ?>"><i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p></a></li>
              <li class="nav-item"><a href="donatur.php" class="nav-link <?= aktif('donatur') ?>"><i class="nav-icon bi bi-people"></i><p>Data Donatur</p></a></li>
              <li class="nav-item"><a href="donasi.php" class="nav-link <?= aktif('donasi') ?>"><i class="nav-icon bi bi-gift"></i><p>Data Donasi</p></a></li>
              <li class="nav-item"><a href="laporan.php" class="nav-link <?= aktif('laporan') ?>"><i class="nav-icon bi bi-file-earmark-text"></i><p>Riwayat &amp; Laporan</p></a></li>
            </ul>
          </nav>
        </div>
      </aside>

      <!-- ISI HALAMAN -->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <h3 class="mb-0"><?= h($judul) ?></h3>
          </div>
        </div>
        <div class="app-content">
          <div class="container-fluid">
            <?php
            // tampilkan pesan sukses/gagal (kalau ada)
            if (isset($_SESSION['pesan'])) {
              echo "<div class='alert alert-" . $_SESSION['pesan'][0] . " alert-dismissible fade show'>" . h($_SESSION['pesan'][1]) .
                "<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
              unset($_SESSION['pesan']);
            }
            ?>
