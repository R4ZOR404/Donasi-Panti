<?php
// CRUD DONATUR dalam satu file. Aksi dipilih lewat ?aksi=tambah | edit | hapus (kosong = daftar)
$judul = "Data Donatur";
require_once 'header.php';

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

// ---------- HAPUS ----------
if ($aksi == 'hapus') {
  if ($db->countWhere("donasi", ['id_donatur' => esc($id)]) > 0) {
    pesan('warning', 'Donatur tidak bisa dihapus karena sudah punya donasi. Hapus donasinya dulu.');
  } else {
    $db->del("donatur", ['id' => esc($id)]);
    pesan('success', 'Data donatur berhasil dihapus.');
  }
  header("location: donatur.php");
  exit;
}

// ---------- SIMPAN (tambah / edit) ----------
if (isset($_POST['csimpan'])) {
  $nama = trim($_POST['tnama']);
  $alamat = trim($_POST['talamat']);
  $hp = trim($_POST['thp']);

  if ($nama == '' || $alamat == '' || !preg_match('/^[0-9+]{8,20}$/', $hp)) {
    echo "<div class='alert alert-danger'>Data tidak valid. Semua kolom wajib diisi dan No. HP berupa angka (8-20 digit).</div>";
  } else {
    if ($id == '') {
      $ok = $db->insert("donatur", ['nama' => $nama, 'alamat' => $alamat, 'no_hp' => $hp]);
    } else {
      $ok = $db->save("donatur", ['nama' => esc($nama), 'alamat' => esc($alamat), 'no_hp' => esc($hp)], ['id' => esc($id)]);
    }
    pesan($ok ? 'success' : 'danger', $ok ? 'Data donatur berhasil disimpan.' : 'Data donatur gagal disimpan.');
    header("location: donatur.php");
    exit;
  }
}

// ---------- FORM ----------
if ($aksi == 'tambah' || $aksi == 'edit') {
  $data = ['nama' => '', 'alamat' => '', 'no_hp' => ''];
  if ($aksi == 'edit') {
    $data = $db->get("donatur", ['id' => esc($id)]);
    if (!$data) {
      pesan('danger', 'Data donatur tidak ditemukan.');
      header("location: donatur.php");
      exit;
    }
  }
  ?>
  <div class="card">
    <div class="card-header"><h3 class="card-title"><?= $aksi == 'edit' ? 'Edit' : 'Tambah' ?> Donatur</h3></div>
    <form method="post" action="">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Nama Donatur</label>
          <input type="text" name="tnama" class="form-control" required maxlength="100" value="<?= h($data['nama']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="talamat" class="form-control" rows="3" required maxlength="255"><?= h($data['alamat']) ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">No. HP</label>
          <input type="text" name="thp" class="form-control" required pattern="[0-9+]{8,20}" title="Angka 8-20 digit" value="<?= h($data['no_hp']) ?>">
        </div>
      </div>
      <div class="card-footer">
        <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
        <a href="donatur.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
  <?php
} else {
  // ---------- DAFTAR + PENCARIAN ----------
  $tcari = isset($_GET['tcari']) ? trim($_GET['tcari']) : '';
  if ($tcari == '') {
    $data = $db->show("donatur");
  } else {
    $k = esc($tcari);
    $data = $db->sql("select * from donatur where nama like '%$k%' or alamat like '%$k%' or no_hp like '%$k%'");
  }
  ?>
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Daftar Donatur</h3>
      <div class="card-tools"><a href="donatur.php?aksi=tambah" class="btn btn-success btn-sm">+ Tambah</a></div>
    </div>
    <div class="card-body">
      <form method="get" action="" class="row g-2 mb-3">
        <div class="col-sm-5">
          <input type="text" name="tcari" class="form-control" placeholder="Cari nama / alamat / no. HP" value="<?= h($tcari) ?>">
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-primary">Cari</button>
          <?php if ($tcari != '') { ?><a href="donatur.php" class="btn btn-secondary">Reset</a><?php } ?>
        </div>
      </form>
      <div class="table-responsive">
        <table class="table table-striped">
          <tr><th>No</th><th>Nama</th><th>Alamat</th><th>No. HP</th><th>Opsi</th></tr>
          <?php
          $n = 0;
          foreach ($data as $d) {
            $n++;
            echo "<tr><td>$n</td><td>" . h($d['nama']) . "</td><td>" . h($d['alamat']) . "</td><td>" . h($d['no_hp']) . "</td>
            <td class='text-nowrap'>
              <a href='laporan.php?donatur=$d[id]' class='btn btn-info btn-sm'>Riwayat</a>
              <a href='donatur.php?aksi=edit&id=$d[id]' class='btn btn-warning btn-sm'>Edit</a>
              <a href='javascript:konfirmasi(\"donatur.php?aksi=hapus&id=$d[id]\")' class='btn btn-danger btn-sm'>Hapus</a>
            </td></tr>";
          }
          if ($n == 0) {
            echo "<tr><td colspan='5' align='center'>Data tidak ditemukan.</td></tr>";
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
