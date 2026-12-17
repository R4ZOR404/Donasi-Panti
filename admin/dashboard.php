<?php
$judul = "Dashboard";
require_once 'header.php';

// ringkasan data (diambil memakai $db->sql)
$jmlDonatur = $db->sql("select count(*) as n from donatur")[0]['n'];
$totalUang = $db->sql("select coalesce(sum(nominal),0) as n from donasi where jenis='uang'")[0]['n'];
$jmlBarang = $db->sql("select count(*) as n from donasi where jenis='barang'")[0]['n'];
$awal = date('Y-m-01');
$akhir = date('Y-m-t');
$uangBulanIni = $db->sql("select coalesce(sum(nominal),0) as n from donasi where jenis='uang' and tanggal between '$awal' and '$akhir'")[0]['n'];

$terbaru = $db->sql("select d.*, t.nama from donasi d join donatur t on t.id=d.id_donatur order by d.tanggal desc, d.id desc limit 5");
?>
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-primary">
      <div class="inner"><h3><?= $jmlDonatur ?></h3><p>Total Donatur</p></div>
      <a href="donatur.php" class="small-box-footer link-light">Lihat data <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success">
      <div class="inner"><h3><?= rupiah($totalUang) ?></h3><p>Total Donasi Uang</p></div>
      <a href="donasi.php?jenis=uang" class="small-box-footer link-light">Lihat data <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-warning">
      <div class="inner"><h3><?= $jmlBarang ?></h3><p>Donasi Barang</p></div>
      <a href="donasi.php?jenis=barang" class="small-box-footer link-dark">Lihat data <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box text-bg-danger">
      <div class="inner"><h3><?= rupiah($uangBulanIni) ?></h3><p>Uang Masuk Bulan Ini</p></div>
      <a href="laporan.php?dari=<?= $awal ?>&sampai=<?= $akhir ?>" class="small-box-footer link-light">Lihat laporan <i class="bi bi-link-45deg"></i></a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">5 Donasi Terbaru</h3></div>
  <div class="card-body table-responsive p-0">
    <table class="table table-striped mb-0">
      <tr><th>Tanggal</th><th>Donatur</th><th>Jenis</th><th>Donasi</th></tr>
      <?php
      foreach ($terbaru as $d) {
        if ($d['jenis'] == 'uang') {
          $isi = rupiah($d['nominal']) . " (" . h($d['metode']) . ")";
        } else {
          $isi = h($d['jumlah'] . " " . $d['satuan'] . " " . $d['nama_barang']);
        }
        echo "<tr><td>" . tgl($d['tanggal']) . "</td><td>" . h($d['nama']) . "</td><td>" . ucfirst($d['jenis']) . "</td><td>$isi</td></tr>";
      }
      if (count($terbaru) == 0) {
        echo "<tr><td colspan='4' align='center'>Belum ada donasi.</td></tr>";
      }
      ?>
    </table>
  </div>
</div>
<?php require_once 'footer.php'; ?>
