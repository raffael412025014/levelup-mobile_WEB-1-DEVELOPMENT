<section class="wide banner habits-banner">
  <div>
    <p class="label">HABITS</p>
    <h1>Habits Tracker</h1>
    <p class="lead">Centang kebiasaan baikmu hari ini.</p>
  </div>
  <img src="assets/img/habits.jpg" alt="Habits Tracker">
</section>

<section class="wide habits-layout">
  <div class="habit-intro">
    <h2>Mengapa Melacak Kebiasaan?</h2>
    <p>Apa yang dicatat akan lebih mudah dijaga. Dengan mencentang satu kebiasaan setiap hari, kamu membangun bukti nyata bahwa dirimu konsisten, dan bukti itu menumbuhkan motivasi.</p>
    <p>Mulailah dari kebiasaan kecil yang realistis. Tidak perlu sempurna; cukup hadir di hari berikutnya.</p>
  </div>

  <div class="habit-panel">
    <h2>Kebiasaan Hari Ini</h2>
    <div class="habit-grid">
      <?php foreach ($habits as $h): ?>
        <label class="habit">
          <input type="checkbox">
          <span class="box"></span><?= e($h) ?>
        </label>
      <?php endforeach; ?>
    </div>
  </div>
</section>
