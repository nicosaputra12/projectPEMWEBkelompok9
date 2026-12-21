<?php
$judul = 'Contact Us';
$nama = $komentar = $error = '';
$terkirim = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $komentar = trim($_POST['komentar']);
    if ($nama == '' || $komentar == '') {
        $error = 'Nama dan komentar tidak boleh kosong!';
    } else {
        $terkirim = true;
    }
}
include 'includes/header.php';
?>

<h2>Contact Us</h2>
<?php if ($error) { ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="post" class="mb-4">
  <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" value="<?= htmlspecialchars($nama) ?>">
  <textarea name="komentar" class="form-control mb-2" placeholder="Komentar"><?= htmlspecialchars($komentar) ?></textarea>
  <button class="btn btn-dark">Kirim</button>
</form>

<?php if ($terkirim) { ?>
  <div class="alert alert-success">
    <b>Terima kasih, <?= htmlspecialchars($nama) ?>!</b><br>
    Komentar Anda: <?= htmlspecialchars($komentar) ?>
  </div>
<?php } ?>
<?php include 'includes/footer.php'; ?>
