<?php
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$nav = [
    'home' => 'Home', 
    'about' => 'About', 
    'articles' => 'Articles',
    'habits' => 'Habits', 
    'goals' => 'Goals', 
    'credit' => 'Credit',
];

// Profil developer (halaman Credit). Foto: assets/img/developer.jpg
$developer = [
    'name'       => 'Raffael Benediktus Lolaroh',
    'university' => 'Universitas Kristen Krida Wacana (UKRIDA)',
    'major'      => 'Informatika',
    'nim'        => '412025014',
    'course'     => 'Pemrograman Web I',
    'email'      => 'raffael.412025014@civitas.ukrida.ac.id',
    'bio'        => 'Perubahan besar selalu dimulai dari langkah kecil yang dilakukan setiap hari.',
    'instagram'  => 'https://www.instagram.com/raffaelbndc_?fqnt=N2ZjdnFueHV5bnVn',

];

// Artikel pertama menjadi artikel utama (featured)
$articles = [
    ['title' => 'Berapa Lama Membentuk Kebiasaan? Bukan 21 Hari', 'category' => 'Sains Kebiasaan', 'read' => '4 menit baca',
     'excerpt' => 'Mitos 21 hari sudah lama beredar. Penelitian di University College London menunjukkan kenyataan yang lebih jujur — dan lebih menenangkan.'],
    ['title' => 'Kekuatan Perbaikan 1% Setiap Hari', 'category' => 'Motivasi', 'read' => '3 menit baca',
     'excerpt' => 'Jika kamu membaik 1% setiap hari selama setahun, hasilnya hampir 38 kali lipat. Matematika sederhana di balik langkah kecil.'],
    ['title' => 'Aturan Dua Menit untuk Mengalahkan Menunda', 'category' => 'Produktivitas', 'read' => '3 menit baca',
     'excerpt' => 'Bagian tersulit dari kebiasaan baru adalah memulainya. Kecilkan langkah pertama hingga cukup dua menit.'],
    ['title' => 'Teknik Pomodoro: Fokus 25 Menit, Istirahat 5', 'category' => 'Fokus', 'read' => '3 menit baca',
     'excerpt' => 'Metode sederhana dari Francesco Cirillo untuk menjaga fokus tanpa kelelahan.'],
];

$habits = ['Minum 8 gelas air', 'Olahraga 15 menit', 'Baca 10 halaman', 'Tidur sebelum 23.00', 'Refleksi diri 5 menit'];

$principles = [
    ['01', 'Konsistensi', 'Sedikit tetapi rutin mengalahkan banyak tetapi sesekali.'],
    ['02', 'Disiplin',    'Bertindak sesuai rencana, bahkan saat motivasi sedang turun.'],
    ['03', 'Fokus',       'Pilih yang terpenting, lalu selesaikan satu per satu.'],
    ['04', 'Semangat',    'Memberikan semangat kepada semua orang.']
];

$steps = [
    ['1', 'Tulis',  'Rumuskan tujuan dengan kalimat yang jelas dan spesifik.'],
    ['2', 'Ukur',   'Tentukan angka atau tanda yang membuktikan kamu berhasil.'],
    ['3', 'Pecah',  'Bagi menjadi langkah kecil yang bisa dikerjakan hari ini.'],
    ['4', 'Tinjau', 'Evaluasi tiap minggu, lalu sesuaikan arah jika perlu.'],
];
