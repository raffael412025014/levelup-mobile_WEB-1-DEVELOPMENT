<section class="wide banner goals-banner">
  <h1>Find Your Goals</h1>
  <p class="lead">Tujuan memberi arah pada setiap langkah kecil. Tulis dengan jelas, pecah menjadi tindakan, dan tinjau secara berkala agar kamu terus bergerak ke arah yang benar.</p>
</section>

<section class="wide steps-wrap">
  <h2>Empat Langkah Menyusun Tujuan</h2>
  <div class="steps">
    <?php foreach ($steps as $s): ?>
      <div class="step">
        <span class="snum"><?= e($s[0]) ?></span>
        <h3><?= e($s[1]) ?></h3>
        <p><?= e($s[2]) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="wide reminder">
  <div>
    <p class="label light">PENGINGAT</p>
    <h2>Tujuan tanpa tindakan hanyalah angan.</h2>
  </div>
  <blockquote>“Perjalanan seribu mil dimulai dari satu langkah.”</blockquote>
</section>

<section class="wide planner">
  <h2>Goal Planner</h2>
  <form id="goal-form" class="goal-form">
    <input type="text" id="goal-title" maxlength="60" placeholder="Tulis tujuanmu di sini…" required>
    <button type="submit">Tambah</button>
  </form>
  <ul id="goal-list" class="goal-list"></ul>
</section>
