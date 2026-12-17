<?php
function tampilHeader(string $judul, string $aktif): void {
    $menu = ['index' => ['index.php', 'Cek kelayakan'],
             'daftar' => ['daftar.php', 'Daftar beasiswa'],
             'target' => ['target.php', 'Target IPK']];
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($judul) ?> · Cek Beasiswa</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
  <nav>
    <?php foreach ($menu as $k => [$url, $teks]): ?>
      <a href="<?= $url ?>" <?= $k === $aktif ? 'class="aktif" aria-current="page"' : '' ?>><?= $teks ?></a>
    <?php endforeach; ?>
  </nav>
<?php
}

function tampilFooter(): void { ?>
  <footer>Data beasiswa adalah data contoh untuk keperluan tugas.</footer>
</main>
</body>
</html>
<?php
}
