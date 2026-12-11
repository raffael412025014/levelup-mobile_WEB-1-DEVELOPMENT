<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">

<section class="wide credit">
  <div class="portrait"><img src="assets/img/developer.jpg" alt="Foto <?= e($developer['name']) ?>"></div>
  <div>
    <h1>The Developer</h1>
    <p class="lead">Website LEVELUP dibuat untuk keperluan Ujian Akhir Semester dalam Mata Kuliah Pemrograman Web I.</p>
    <h2 class="dev-name"><?= e($developer['name']) ?></h2>
    <div class="bio-panel">
      <p><?= e($developer['bio']) ?></p>
      <dl>
        <div><dt>Universitas</dt><dd><a href="<?= e($developer['uni']) ?>" target="_blank" rel="noopener">
          <i class="bi bi-mortarboard-fill"></i> Universitas Kristen Krida Wacana (UKRIDA)</a></dd></div>
        <div><dt>Program Studi</dt><dd><i class="bi bi-android"></i> Informatika</dd></div>
        <div><dt>NIM</dt><dd><i class="bi bi-database"></i> 412025014</dd></div>
        <div><dt>Mata Kuliah</dt><dd><i class="bi bi-wallet-fill"></i> Pemrograman Web I</dd></div>
        <div><dt>Email</dt><dd><i class="bi bi-envelope"></i> raffael.412025014@civitas.ukrida.ac.id</a></dd></div>
        <div><dt>Instagram</dt><dd><a href="<?= e($developer['instagram']) ?>" target="_blank" rel="noopener">
          <i class="bi bi-instagram"></i> @raffaelbndc_</a></dd></div>
        <div><dt>WhatsApp</dt><dd><a href="<?= e($developer['whatsapp']) ?>" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp"></i> 085779109133</a></dd></div>
        <div><dt>GitHub</dt><dd><a href="<?= e($developer['github']) ?>" target="_blank" rel="noopener">
         <i class="bi bi-github"></i> Raffael</a></dd></div>
      </dl>
    </div>
  <section class="wide credit" style="margin-bottom: 150px;">
  </div>
</section>