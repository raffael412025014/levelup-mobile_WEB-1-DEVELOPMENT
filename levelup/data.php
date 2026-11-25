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
    'uni'        => 'https://www.ukrida.ac.id/web/',
    'bio'        => 'Yesaya 42 : 6',
    'instagram'  => 'https://www.instagram.com/raffaelbndc_?fqnt=N2ZjdnFueHV5bnVn',
    'whatsapp'   => 'https://wa.me/6285779109133',
    'github'     => 'https://github.com/raffael412025014'
];

// Artikel pertama menjadi artikel utama (featured)
$articles = [
    ['title' => 'Berapa Lama Membentuk Kebiasaan? Bukan 21 Hari', 
     'category' => 'Sains Kebiasaan',
     'excerpt' => 'Teori lawas bahwa manusia hanya butuh 21 hari atau 3 minggu untuk mengubah dan membentuk sebuah kebiasaan dipatahkan penelitian baru-baru ini.',
     'url' => 'https://www.detik.com/edu/detikpedia/d-6691589/teori-21-hari-dipatahkan-lalu-berapa-lama-kebiasaan-bisa-terbentuk' ],
    ['title' => 'Kekuatan Perbaikan 1% Setiap Hari', 
     'category' => 'Motivasi',
     'excerpt' => 'Seringkali cara Anda berpikir tentang diri Anda berbeda dengan kenyataan. Bagaimana Anda memandang diri Anda sendiri sangat tergantung pada Anda! Akibatnya, Anda bisa memiliki citra yang jauh lebih negatif tentang diri Anda.',
     'url' => 'https://www.alwujud.com/id/self-confidence/?gad_source=1&gad_campaignid=23552344778&gbraid=0AAAAADAABRdyfH-cEpz0FzieD0SR0U-yp&gclid=Cj0KCQiAiJXYBhD_ARIsAAx2AHkP6tATwaddR6Grl16uivoi0n2nGfAXq3lwat2pWeebHjs2vkkhR9waAuE0EALw_wcB'],
    ['title' => 'Aturan Dua Menit untuk Mengalahkan Menunda', 
     'category' => 'Produktivitas',
     'excerpt' => 'Bagian tersulit dari kebiasaan baru adalah memulainya. Kecilkan langkah pertama hingga cukup dua menit.',
     'url' => 'https://www.generali.co.id/id/healthyliving/healthy-wealth/cara-menghindari-menunda-nunda-pekerjaan'],
    ['title' => 'Teknik Pomodoro: Fokus 25 Menit, Istirahat 5', 
     'category' => 'Fokus',
     'excerpt' => 'Metode sederhana yang kini semakin populer untuk meningkatkan fokus dan produktivitas belajar atau bekerja.',
     'url' => 'https://www.alodokter.com/teknik-pomodoro-cara-efektif-tingkatkan-fokus-dan-produktivitas'],
];

$habits = ['Minum 8 gelas air', 
           'Olahraga 15 menit', 
           'Baca 10 halaman', 
           'Tidur sebelum 23.00', 
           'Refleksi diri 5 menit'
           ];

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
