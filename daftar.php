<?php
require __DIR__ . '/lib/cek.php';
require __DIR__ . '/lib/layout.php';
$daftar = require __DIR__ . '/data/beasiswa.php';

$q = trim($_GET['q'] ?? '');
$tampil = array_filter($daftar, fn($b) => $q === '' || stripos($b['nama'] . ' ' . $b['penyelenggara'], $q) !== false);

tampilHeader('Daftar beasiswa', 'daftar');
?>
  <header>
    <h1>Daftar beasiswa</h1>
    <p>Lihat semua beasiswa beserta syaratnya. Ketik sebagian nama atau penyelenggara untuk mempersempit daftar.</p>
  </header>

  <form method="get" class="cari">
    <label>Cari beasiswa <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Contoh: prestasi"></label>
    <button type="submit">Cari</button>
  </form>

  <section class="hasil">
    <?php if (!$tampil): ?>
      <p class="error">Tidak ada beasiswa yang cocok dengan "<?= htmlspecialchars($q) ?>". Coba kata lain atau kosongkan pencarian.</p>
    <?php endif; ?>
    <?php foreach ($tampil as $b): ?>
      <article class="netral">
        <h3><?= htmlspecialchars($b['nama']) ?></h3>
        <p class="penyelenggara"><?= htmlspecialchars($b['penyelenggara']) ?></p>
        <ul>
          <?php foreach (labelSyarat($b['syarat']) as $s): ?>
            <li>• <?= htmlspecialchars($s) ?></li>
          <?php endforeach; ?>
        </ul>
      </article>
    <?php endforeach; ?>
  </section>
<?php tampilFooter();
