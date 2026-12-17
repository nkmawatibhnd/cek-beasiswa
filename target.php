<?php
require __DIR__ . '/lib/cek.php';
require __DIR__ . '/lib/layout.php';
$daftar = require __DIR__ . '/data/beasiswa.php';

$error = '';
$ok = false;
$ipk = (float) ($_POST['ipk'] ?? 0);
$sksLalu = (int) ($_POST['sks_lalu'] ?? 0);
$sksIni = (int) ($_POST['sks_ini'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($ipk < 0 || $ipk > 4) $error = 'IPK harus antara 0 dan 4.';
    elseif ($sksLalu < 1) $error = 'SKS yang sudah ditempuh minimal 1.';
    elseif ($sksIni < 1 || $sksIni > 24) $error = 'SKS semester ini harus antara 1 dan 24.';
    else $ok = true;
}

// Target = syarat IPK minimal tiap beasiswa (tanpa duplikat), dari kecil ke besar.
$target = [];
foreach ($daftar as $b) {
    if (isset($b['syarat']['ipk_min'])) $target[(string) $b['syarat']['ipk_min']][] = $b['nama'];
}
ksort($target);

tampilHeader('Target IPK', 'target');
?>
  <header>
    <h1>Target IPK</h1>
    <p>Hitung nilai semester ini (IPS) yang kamu butuhkan supaya IPK mencapai syarat tiap beasiswa.</p>
  </header>

  <form method="post">
    <div class="row">
      <label>IPK saat ini <input type="number" name="ipk" step="0.01" min="0" max="4" required value="<?= htmlspecialchars((string) ($_POST['ipk'] ?? '')) ?>"></label>
      <label>Total SKS yang sudah ditempuh <input type="number" name="sks_lalu" min="1" required value="<?= htmlspecialchars((string) ($_POST['sks_lalu'] ?? '')) ?>"></label>
    </div>
    <label>SKS yang diambil semester ini <input type="number" name="sks_ini" min="1" max="24" required value="<?= htmlspecialchars((string) ($_POST['sks_ini'] ?? '')) ?>"></label>
    <button type="submit">Hitung IPS yang dibutuhkan</button>
  </form>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php elseif ($ok): ?>
    <section class="hasil">
      <h2>IPS minimal semester ini</h2>
      <div class="tabel-scroll">
      <table>
        <tr><th>Syarat IPK</th><th>IPS dibutuhkan</th><th>Keterangan</th><th>Beasiswa</th></tr>
        <?php foreach ($target as $min => $nama): ?>
          <?php
            $perlu = ipsDibutuhkan($ipk, $sksLalu, $sksIni, (float) $min);
            if ($perlu <= 0) {
                $ket = 'Sudah aman, berapa pun nilainya'; $kelas = 'ok'; $tampilNilai = max(0, round($perlu, 2));
            } elseif ($perlu > 4) {
                $ket = 'Tidak tercapai semester ini'; $kelas = 'no'; $tampilNilai = round($perlu, 2);
            } else {
                $ket = 'Masih mungkin dicapai'; $kelas = ''; $tampilNilai = round($perlu, 2);
            }
          ?>
          <tr>
            <td><?= number_format((float) $min, 2) ?></td>
            <td><?= number_format($tampilNilai, 2) ?></td>
            <td class="<?= $kelas ?>"><?= $ket ?></td>
            <td><?= htmlspecialchars(implode(', ', $nama)) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
      </div>
      <p class="catatan">Rumus: (IPK target × total SKS − IPK sekarang × SKS lalu) ÷ SKS semester ini. IPS maksimal adalah 4,00.</p>
    </section>
  <?php endif; ?>
<?php tampilFooter();
