<?php
require_once __DIR__ . '/ui.php';
$dir = $dir ?? '';
$pageTitle = $pageTitle ?? 'The TechVault';
$current = basename($_SERVER['SCRIPT_NAME'] ?? '');
$nav = ['index.php'=>'Home','producten.php'=>'Alle producten','iphones.php'=>'iPhones','consoles.php'=>'Consoles','games.php'=>'Games'];
?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b1120">
<title><?= e($pageTitle) ?> | The TechVault</title>
<link rel="stylesheet" href="<?= e($dir) ?>style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
<script defer src="<?= e($dir) ?>shop.js?v=<?= filemtime(__DIR__ . '/../shop.js') ?>"></script>
</head>
<body>
<a class="skip" href="#main">Direct naar inhoud</a>
<header class="site-header"><div class="nav-wrap">
<a class="brand" href="<?= e($dir) ?>index.php"><span class="brand-mark">T<span>V</span></span><span>THE <b>TECHVAULT</b><small>TECH. PLAY. REPEAT.</small></span></a>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="navigation">☰ <span>Menu</span></button>
<nav id="navigation" aria-label="Hoofdnavigatie"><?php foreach($nav as $url=>$label): ?><a href="<?= e($dir.$url) ?>" <?= $current===$url?'aria-current="page"':'' ?>><?= e($label) ?></a><?php endforeach; ?></nav>
<a class="saved-link" href="<?= e($dir) ?>producten.php?favorites=1" aria-label="Favorieten">♡ <span data-favorite-count>0</span></a>
</div></header>
<main id="main">
