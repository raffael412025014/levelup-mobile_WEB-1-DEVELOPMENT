<?php
require 'data.php';

// Pilih halaman dengan switch statement
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'about':    $file = 'pages/about.php';    break;
    case 'articles': $file = 'pages/articles.php'; break;
    case 'habits':   $file = 'pages/habits.php';   break;
    case 'goals':    $file = 'pages/goals.php';    break;
    case 'credit':   $file = 'pages/credit.php';   break;
    default:         $page = 'home'; $file = 'pages/home.php';
}

include 'includes/header.php';
include $file;
include 'includes/footer.php';
