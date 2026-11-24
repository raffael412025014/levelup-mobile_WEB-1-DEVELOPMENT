<section class="wide credit">
  <div class="portrait"><img src="assets/img/developer.jpg" alt="Foto <?= e($developer['name']) ?>"></div>
  <div>
    <h1>The Developer</h1>
    <p class="lead">Website LEVELUP dirancang dan dikembangkan secara mandiri sebagai Final Project untuk mata kuliah Pemrograman Web 1.</p>
    <h2 class="dev-name"><?= e($developer['name']) ?></h2>
    <div class="bio-panel">
      <p><?= e($developer['bio']) ?></p>
      <dl>
        <div><dt>Universitas</dt><dd><?= e($developer['university']) ?></dd></div>
        <div><dt>Program Studi</dt><dd><?= e($developer['major']) ?></dd></div>
        <div><dt>NIM</dt><dd><?= e($developer['nim']) ?></dd></div>
        <div><dt>Mata Kuliah</dt><dd><?= e($developer['course']) ?></dd></div>
        <div><dt>Email</dt><dd><?= e($developer['email']) ?></dd></div>
        <div><dt>Instagram</dt>
        <dd><a href="<?= e($developer['instagram']) ?>" target="_blank" rel="noopener">@raffaelbndc_</a>
      </dd></div>
      </dl>
      <ul class="chips">
      </ul>
    </div>
  </div>
</section>
