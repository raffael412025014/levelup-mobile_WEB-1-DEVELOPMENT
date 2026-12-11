<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($nav[$page]) ?> — LEVELUP.</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <script>
    
    // Layar >= 768px: tampilan desktop (dirancang 1440px) diskalakan proporsional agar susunannya tidak berubah.
    // Layar ponsel (< 768px): memakai tampilan mobile dari style.css.
    function fit() { document.documentElement.style.zoom = innerWidth >= 768 ? Math.min(1, innerWidth / 1440) : 1; }
    fit();
    addEventListener('resize', fit);
  </script>
</head>
<body>
<header class="container header">
  <a class="brand" href="index.php?page=home">LEVELUP<span>.</span></a>

   <!-- TOMBOL GARIS 3: tambahkan di sini -->
  <button class="menu-btn" aria-label="Menu"
    onclick="document.querySelector('.nav').classList.toggle('open')">
    <i class="bi bi-list"></i>
  </button>

  <nav class="nav">
    <?php foreach ($nav as $key => $label): ?>
      <a href="index.php?page=<?= $key ?>"
      <?= $page === $key ? ' class="active"' : '' ?>>
      <?= $label ?>
    </a>
    <?php endforeach; ?>
    <button class="theme" onclick="document.body.classList.toggle('dark'); 
  localStorage.setItem('dark', document.body.classList.contains('dark'))">
    <i class="bi bi-moon-stars-fill"></i></button>
  </button>
  </nav>
</header>
<main>
