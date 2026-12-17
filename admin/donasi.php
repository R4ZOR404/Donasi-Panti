<?php
// CRUD DONASI (uang & barang) dalam satu file. Aksi lewat ?aksi=tambah | edit | hapus (kosong = daftar)
$judul = "Data Donasi";
require_once 'header.php';

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$metodeList = ['Tunai', 'Transfer', 'QRIS', 'E-Wallet'];

// ---------- HAPUS ----------
if ($aksi == 'hapus') {
  $db->del("donasi", ['id' => esc($id)]);
  pesan('success', 'Data donasi berhasil dihapus.');
  header("location: donasi.php");
  exit;
}

// ---------- SIMPAN (tambah / edit) ----------
if (isset($_POST['csimpan'])) {
  $donatur = $_POST['tdonatur'];
  $jenis = $_POST['tjenis'];
  $tanggal = $_POST['ttanggal'];
  $ket = trim($_POST['tket']);
  $nominal = (int)$_POST['tnominal'];
  $metode = $_POST['tmetode'];
  $barang = trim($_POST['tbarang']);
  $jumlah = (int)$_POST['tjumlah'];
  $satuan = trim($_POST['tsatuan']);

  $tglOk = DateTime::createFromFormat('Y-m-d', $tanggal) !== false;
  $donaturOk = $db->countWhere("donatur", ['id' => esc($donatur)]) > 0;
  if ($jenis == 'uang') {
    $isiOk = $nominal >= 1 && in_array($metode, $metodeList);
  } elseif ($jenis == 'barang') {
    $isiOk = $barang != '' && $jumlah >= 1 && $satuan != '';
  } else {
    $isiOk = false;
  }

  if (!$donaturOk || !$tglOk || !$isiOk) {
    echo "<div class='alert alert-danger'>Data tidak valid. Periksa kembali donatur, tanggal, dan isi donasi.</div>";
  } else {
    if ($jenis == 'uang') {
      $barang = $satuan = '';
      $jumlah = 0;
    } else {
      $nominal = 0;
      $metode = '';
    }

    if ($id == '') {
      $ok = $db->insert("donasi", [
        'id_donatur' => $donatur, 'jenis' => $jenis, 'tanggal' => $tanggal,
        'nominal' => $nominal, 'metode' => $metode,
        'nama_barang' => $barang, 'jumlah' => $jumlah, 'satuan' => $satuan,
        'keterangan' => $ket
      ]);
    } else {
      $ok = $db->save("donasi", [
        'id_donatur' => esc($donatur), 'tanggal' => esc($tanggal),
        'nominal' => $nominal, 'metode' => esc($metode),
        'nama_barang' => esc($barang), 'jumlah' => $jumlah, 'satuan' => esc($satuan),
        'keterangan' => esc($ket)
      ], ['id' => esc($id)]);
    }
    pesan($ok ? 'success' : 'danger', $ok ? 'Data donasi berhasil disimpan.' : 'Data donasi gagal disimpan.');
    header("location: donasi.php");
    exit;
  }
}

// ---------- FORM ----------
if ($aksi == 'tambah' || $aksi == 'edit') {
  $data = ['id_donatur' => '', 'jenis' => 'uang', 'tanggal' => date('Y-m-d'), 'nominal' => '', 'metode' => 'Tunai',
           'nama_barang' => '', 'jumlah' => '', 'satuan' => '', 'keterangan' => ''];
  if ($aksi == 'edit') {
    $data = $db->get("donasi", ['id' => esc($id)]);
    if (!$data) {
      pesan('danger', 'Data donasi tidak ditemukan.');
      header("location: donasi.php");
      exit;
    }
  }
  $listDonatur = $db->sql("select id, nama from donatur order by nama");
  ?>
  <div class="card">
    <div class="card-header"><h3 class="card-title"><?= $aksi == 'edit' ? 'Edit' : 'Tambah' ?> Donasi</h3></div>
    <form method="post" action="">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Donatur</label>
          <select name="tdonatur" class="form-select" required>
            <option value="">- Pilih donatur -</option>
            <?php foreach ($listDonatur as $t) {
              echo "<option value='$t[id]'" . ($t['id'] == $data['id_donatur'] ? ' selected' : '') . ">" . h($t['nama']) . "</option>";
            } ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Jenis Donasi</label>
          <?php if ($aksi == 'edit') { ?>
            <input type="hidden" name="tjenis" id="tjenis" value="<?= h($data['jenis']) ?>">
            <input type="text" class="form-control" value="<?= ucfirst($data['jenis']) ?>" disabled>
          <?php } else { ?>
            <select name="tjenis" id="tjenis" class="form-select" onchange="ubahJenis()">
              <option value="uang">Uang</option>
              <option value="barang">Barang</option>
            </select>
          <?php } ?>
        </div>
        <div class="mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="ttanggal" class="form-control" required value="<?= h($data['tanggal']) ?>">
        </div>

        <!-- isian khusus donasi UANG -->
        <div id="boxUang">
          <div class="mb-3">
            <label class="form-label">Nominal (Rp)</label>
            <input type="number" name="tnominal" class="form-control" min="1" value="<?= h($data['nominal']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Metode</label>
            <select name="tmetode" class="form-select">
              <?php foreach ($metodeList as $m) {
                echo "<option" . ($m == $data['metode'] ? ' selected' : '') . ">$m</option>";
              } ?>
            </select>
          </div>
        </div>

        <!-- isian khusus donasi BARANG -->
        <div id="boxBarang">
          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="tbarang" class="form-control" maxlength="100" value="<?= h($data['nama_barang']) ?>">
          </div>
          <div class="row">
            <div class="col-6 mb-3">
              <label class="form-label">Jumlah</label>
              <input type="number" name="tjumlah" class="form-control" min="1" value="<?= h($data['jumlah']) ?>">
            </div>
            <div class="col-6 mb-3">
              <label class="form-label">Satuan</label>
              <input type="text" name="tsatuan" class="form-control" maxlength="20" placeholder="kg, pcs, dus..." value="<?= h($data['satuan']) ?>">
            </div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Keterangan (opsional)</label>
          <input type="text" name="tket" class="form-control" maxlength="255" value="<?= h($data['keterangan']) ?>">
        </div>
      </div>
      <div class="card-footer">
        <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
        <a href="donasi.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
  <script>
    // menampilkan isian sesuai jenis donasi (uang / barang)
    function ubahJenis() {
      var uang = document.getElementById('tjenis').value == 'uang';
      document.getElementById('boxUang').style.display = uang ? '' : 'none';
      document.getElementById('boxBarang').style.display = uang ? 'none' : '';
    }
    ubahJenis();
  </script>
  <?php
} else {
  // ---------- DAFTAR ----------
  $fjenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
  $kondisi = in_array($fjenis, ['uang', 'barang']) ? "where d.jenis='$fjenis'" : "";
  $data = $db->sql("select d.*, t.nama from donasi d join donatur t on t.id=d.id_donatur $kondisi order by d.tanggal desc, d.id desc");
  ?>
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Daftar Donasi</h3>
      <div class="card-tools"><a href="donasi.php?aksi=tambah" class="btn btn-success btn-sm">+ Tambah</a></div>
    </div>
    <div class="card-body">
      <div class="mb-3">
        <a href="donasi.php" class="btn btn-sm <?= $fjenis == '' ? 'btn-primary' : 'btn-outline-primary' ?>">Semua</a>
        <a href="donasi.php?jenis=uang" class="btn btn-sm <?= $fjenis == 'uang' ? 'btn-primary' : 'btn-outline-primary' ?>">Uang</a>
        <a href="donasi.php?jenis=barang" class="btn btn-sm <?= $fjenis == 'barang' ? 'btn-primary' : 'btn-outline-primary' ?>">Barang</a>
      </div>
      <div class="table-responsive">
        <table class="table table-striped">
          <tr><th>No</th><th>Tanggal</th><th>Donatur</th><th>Jenis</th><th>Donasi</th><th>Keterangan</th><th>Opsi</th></tr>
          <?php
          $n = 0;
          foreach ($data as $d) {
            $n++;
            if ($d['jenis'] == 'uang') {
              $isi = rupiah($d['nominal']) . " (" . h($d['metode']) . ")";
            } else {
              $isi = h($d['jumlah'] . " " . $d['satuan'] . " " . $d['nama_barang']);
            }
            echo "<tr><td>$n</td><td>" . tgl($d['tanggal']) . "</td><td>" . h($d['nama']) . "</td><td>" . ucfirst($d['jenis']) . "</td>
            <td>$isi</td><td>" . h($d['keterangan']) . "</td>
            <td class='text-nowrap'>
              <a href='donasi.php?aksi=edit&id=$d[id]' class='btn btn-warning btn-sm'>Edit</a>
              <a href='javascript:konfirmasi(\"donasi.php?aksi=hapus&id=$d[id]\")' class='btn btn-danger btn-sm'>Hapus</a>
            </td></tr>";
          }
          if ($n == 0) {
            echo "<tr><td colspan='7' align='center'>Belum ada data donasi.</td></tr>";
          }
          ?>
        </table>
      </div>
    </div>
  </div>
  <?php
}
require_once 'footer.php';
?>
