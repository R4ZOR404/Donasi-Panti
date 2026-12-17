<?php
// RIWAYAT DONASI PER DONATUR + LAPORAN PER PERIODE (satu halaman, filter bebas)
$judul = "Riwayat & Laporan Donasi";
require_once 'header.php';

$fdonatur = isset($_GET['donatur']) ? $_GET['donatur'] : '';
$fjenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$dari = isset($_GET['dari']) ? $_GET['dari'] : '';
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : '';

// susun kondisi sesuai filter yang diisi
$kondisi = "1=1";
if ($fdonatur != '') {
  $kondisi .= " and d.id_donatur='" . esc($fdonatur) . "'";
}
if (in_array($fjenis, ['uang', 'barang'])) {
  $kondisi .= " and d.jenis='$fjenis'";
}
if ($dari != '' && DateTime::createFromFormat('Y-m-d', $dari)) {
  $kondisi .= " and d.tanggal >= '$dari'";
}
if ($sampai != '' && DateTime::createFromFormat('Y-m-d', $sampai)) {
  $kondisi .= " and d.tanggal <= '$sampai'";
}

$data = $db->sql("select d.*, t.nama from donasi d join donatur t on t.id=d.id_donatur where $kondisi order by d.tanggal, d.id");
$listDonatur = $db->sql("select id, nama from donatur order by nama");

$totalUang = 0;
$jmlBarang = 0;
foreach ($data as $d) {
  if ($d['jenis'] == 'uang') {
    $totalUang += $d['nominal'];
  } else {
    $jmlBarang++;
  }
}
?>
<div class="card no-print">
  <div class="card-header"><h3 class="card-title">Filter</h3></div>
  <div class="card-body">
    <form method="get" action="" class="row g-2">
      <div class="col-md-3">
        <label class="form-label">Donatur</label>
        <select name="donatur" class="form-select">
          <option value="">Semua donatur</option>
          <?php foreach ($listDonatur as $t) {
            echo "<option value='$t[id]'" . ($t['id'] == $fdonatur ? ' selected' : '') . ">" . h($t['nama']) . "</option>";
          } ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-select">
          <option value="">Semua</option>
          <option value="uang" <?= $fjenis == 'uang' ? 'selected' : '' ?>>Uang</option>
          <option value="barang" <?= $fjenis == 'barang' ? 'selected' : '' ?>>Barang</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Dari tanggal</label>
        <input type="date" name="dari" class="form-control" value="<?= h($dari) ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Sampai tanggal</label>
        <input type="date" name="sampai" class="form-control" value="<?= h($sampai) ?>">
      </div>
      <div class="col-md-3 d-flex align-items-end gap-1">
        <button type="submit" class="btn btn-primary">Tampilkan</button>
        <a href="laporan.php" class="btn btn-secondary">Reset</a>
        <button type="button" class="btn btn-outline-dark" onclick="window.print()">Cetak</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Hasil: <?= count($data) ?> donasi</h3>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-striped">
      <tr><th>No</th><th>Tanggal</th><th>Donatur</th><th>Jenis</th><th>Donasi</th><th>Keterangan</th></tr>
      <?php
      $n = 0;
      foreach ($data as $d) {
        $n++;
        if ($d['jenis'] == 'uang') {
          $isi = rupiah($d['nominal']) . " (" . h($d['metode']) . ")";
        } else {
          $isi = h($d['jumlah'] . " " . $d['satuan'] . " " . $d['nama_barang']);
        }
        echo "<tr><td>$n</td><td>" . tgl($d['tanggal']) . "</td><td>" . h($d['nama']) . "</td><td>" . ucfirst($d['jenis']) . "</td><td>$isi</td><td>" . h($d['keterangan']) . "</td></tr>";
      }
      if ($n == 0) {
        echo "<tr><td colspan='6' align='center'>Tidak ada donasi yang cocok.</td></tr>";
      } else {
        echo "<tr class='table-secondary fw-bold'><td colspan='4' class='text-end'>Total uang</td><td colspan='2'>" . rupiah($totalUang) . "</td></tr>";
        echo "<tr class='table-secondary fw-bold'><td colspan='4' class='text-end'>Jumlah catatan donasi barang</td><td colspan='2'>$jmlBarang</td></tr>";
      }
      ?>
    </table>
  </div>
</div>
<?php require_once 'footer.php'; ?>
