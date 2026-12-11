<section class="wide banner center">
  <p class="label">ABOUT LEVELUP</p>
  <h1>Tentang Kami</h1>
</section>

<section class="container about-cols">
  <div>
    <h2>Mengapa LEVELUP Ada?</h2>
    <p>Banyak orang ingin berubah, tetapi berhenti karena targetnya terlalu besar dan terasa jauh. LEVELUP hadir untuk menunjukkan bahwa perubahan tidak harus dramatis. Cukup mulai dari langkah kecil yang bisa dilakukan hari ini.</p>
    <p>Kami percaya pertumbuhan pribadi adalah proses harian: membaca, mencatat, mencoba, dan mengulang. Situs ini dirancang sebagai teman perjalanan yang ringan dan menyenangkan.</p>
  </div>
  
  <div class="divider"></div>
  <div>
    <h2>Apa yang Kamu Dapatkan?</h2>
    <p>Artikel singkat berbasis riset tentang kebiasaan dan produktivitas, pelacak kebiasaan harian, serta perencana tujuan untuk memecah mimpi besar menjadi langkah nyata.</p>
    <p>Semua fitur dibuat sederhana agar kamu bisa fokus pada hal terpenting: bertindak, bukan sekadar merencanakan.</p>
  </div>
</section>

<section class="wide principles-wrap">
  <h2>Empat Prinsip Kami</h2>
  <div class="principles">
    <div class="note"><img src="assets/img/about.jpg" alt="Personal Growth"></div>
    <?php foreach ($principles as $i => $p): ?>
      <div class="principle p<?= $i% 4 + 1 ?> c<?= $i% 4 + 1 ?>">
        <span class="pno"><?= e($p[0]) ?></span>
        <h3><?= e($p[1]) ?></h3>
        <p><?= e($p[2]) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
