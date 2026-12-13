<?php
require __DIR__ . '/lib/cek.php';
$daftar = require __DIR__ . '/data/beasiswa.php';

$m = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $m = [
        'nama'          => trim($_POST['nama'] ?? ''),
        'ipk'           => (float) ($_POST['ipk'] ?? 0),
        'semester'      => (int) ($_POST['semester'] ?? 0),
        'penghasilan'   => (int) preg_replace('/\D/', '', $_POST['penghasilan'] ?? '0'),
        'tanggungan'    => (int) ($_POST['tanggungan'] ?? 0),
        'prestasi'      => isset($_POST['prestasi']),
        'organisasi'    => isset($_POST['organisasi']),
        'beasiswa_lain' => isset($_POST['beasiswa_lain']),
    ];
    if ($m['ipk'] < 0 || $m['ipk'] > 4) $error = 'IPK harus antara 0 dan 4.';
    elseif ($m['semester'] < 1 || $m['semester'] > 14) $error = 'Semester harus antara 1 dan 14.';
}
$v = fn($k, $d = '') => htmlspecialchars((string) ($_POST[$k] ?? $d));
$c = fn($k) => isset($_POST[$k]) ? 'checked' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cek Kelayakan Beasiswa</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
  <header>
    <h1>Cek kelayakan beasiswa</h1>
    <p>Isi data kamu sekali, lalu lihat beasiswa mana yang syaratnya sudah kamu penuhi dan mana yang belum.</p>
  </header>

  <form method="post">
    <label>Nama <input name="nama" value="<?= $v('nama') ?>" placeholder="Contoh: Rina"></label>
    <div class="row">
      <label>IPK <input type="number" name="ipk" step="0.01" min="0" max="4" required value="<?= $v('ipk') ?>"></label>
      <label>Semester <input type="number" name="semester" min="1" max="14" required value="<?= $v('semester') ?>"></label>
    </div>
    <div class="row">
      <label>Penghasilan orang tua / bulan (Rp) <input name="penghasilan" inputmode="numeric" required value="<?= $v('penghasilan') ?>" placeholder="3000000"></label>
      <label>Jumlah tanggungan keluarga <input type="number" name="tanggungan" min="0" required value="<?= $v('tanggungan') ?>"></label>
    </div>
    <fieldset>
      <label class="check"><input type="checkbox" name="prestasi" <?= $c('prestasi') ?>> Punya sertifikat prestasi</label>
      <label class="check"><input type="checkbox" name="organisasi" <?= $c('organisasi') ?>> Aktif di organisasi</label>
      <label class="check"><input type="checkbox" name="beasiswa_lain" <?= $c('beasiswa_lain') ?>> Sedang menerima beasiswa lain</label>
    </fieldset>
    <button type="submit">Cek kelayakan</button>
  </form>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php elseif ($m): ?>
    <?php
      $hasilSemua = array_map(fn($b) => ['b' => $b] + cekKelayakan($m, $b), $daftar);
      usort($hasilSemua, fn($a, $b) => $b['layak'] <=> $a['layak']);
      $jumlahLayak = count(array_filter($hasilSemua, fn($h) => $h['layak']));
    ?>
    <section class="hasil">
      <h2><?= $m['nama'] ? htmlspecialchars($m['nama']) . ', kamu' : 'Kamu' ?> memenuhi syarat <?= $jumlahLayak ?> dari <?= count($daftar) ?> beasiswa</h2>
      <?php foreach ($hasilSemua as $h): ?>
        <article class="<?= $h['layak'] ? 'layak' : 'tidak' ?>">
          <div class="judul">
            <h3><?= htmlspecialchars($h['b']['nama']) ?></h3>
            <span class="status"><?= $h['layak'] ? 'Memenuhi syarat' : 'Belum memenuhi' ?></span>
          </div>
          <p class="penyelenggara"><?= htmlspecialchars($h['b']['penyelenggara']) ?></p>
          <ul>
            <?php foreach ($h['hasil'] as [$ok, $ket]): ?>
              <li class="<?= $ok ? 'ok' : 'no' ?>"><?= $ok ? '✓' : '✗' ?> <?= htmlspecialchars($ket) ?></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
  <footer>Data beasiswa adalah data contoh untuk keperluan tugas.</footer>
</main>
</body>
</html>
