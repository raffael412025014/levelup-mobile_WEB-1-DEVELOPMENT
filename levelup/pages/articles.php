<section class="wide banner">
  <p class="label">ARTICLES</p>
  <h1>Bacaan untuk Menyalakan Semangat</h1>
  <p class="lead">Artikel singkat berbasis riset tentang kebiasaan, fokus, dan pertumbuhan diri.</p>
</section>

<?php $first = $articles[0]; ?>
<section class="wide featured">
  <div class="featured-art"><img src="assets/img/artikel-kebiasaan.jpg" alt="Gambar artikel kebiasaan"></div>
  <div>
    <h2><?= e($first['title']) ?></h2>
    <p class="meta"><?= e($first['category']) ?> · <?= e($first['read']) ?></p>
    <p class="lead"><?= e($first['excerpt']) ?></p>
  </div>
</section>

<section class="wide">
  <h3 class="more-title">MORE TO EXPLORE</h3>
  <div class="cards3">
    <?php foreach (array_slice($articles, 1) as $i => $a): ?>
      <div class="acard c<?= $i% 3 + 1 ?>">
        <span class="tag"><?= e($a['category']) ?></span>
        <h4><?= e($a['title']) ?></h4>
        <p><?= e($a['excerpt']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
