<?php
// Shared header. Each page sets $page_title and $page_desc before including this file.
?><!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $page_title ?></title>
<meta name="description" content="<?= $page_desc ?>">
<script>(function(){var t=null;try{t=localStorage.getItem('calisto-theme')}catch(e){}if(t!=='dark'&&t!=='light')t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.setAttribute('data-theme',t)})();</script>
<meta name="color-scheme" content="light dark">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300;1,9..144,400&family=Inter+Tight:wght@300;400;500;600&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/site.css">
</head>
<body>

<div class="glow" id="glow"></div>

<header class="nav" id="nav">
  <div class="nav-in">
    <a href="index.php" class="logo" aria-label="Calisto Technocast home"><img src="assets/images/header-logo.svg" alt="Calisto Technocast"></a>
    <nav class="links" aria-label="Primary">
      <a href="index.php">Home</a><a href="about.php">About</a><a href="our-process.php">Process</a><a href="products.php">Products</a><a href="machine-shop.php">Machine Shop</a><a href="certificates.php">Certificates</a><div class="dd"><a href="quality-standards.php">Quality <span class="car">▼</span></a><div class="dd-menu"><a href="quality-standards.php">Quality Standards</a><a href="alloys-handled.php">Alloys Handled</a></div></div><a href="calisto-moments.php">Moments</a>
    </nav>
    <a href="contact-us.php" class="btn btn-solid">Request a quote <span class="arr">→</span></a>
    <button class="burger" id="burger" aria-label="Menu"><span></span><span></span></button>
  </div>
</header>
<div class="mnav" id="mnav">
  <a href="index.php">Home</a><a href="about.php">About</a><a href="our-process.php">Process</a><a href="products.php">Products</a><a href="machine-shop.php">Machine Shop</a><a href="certificates.php">Certificates</a><a class="sub" href="quality-standards.php">— Quality Standards</a><a class="sub" href="alloys-handled.php">— Alloys Handled</a><a href="calisto-moments.php">Moments</a><a href="contact-us.php"><em>Contact</em></a>
</div>
