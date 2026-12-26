<?php
/** @var array $content @var string $pageTitle @var string $pageDescription @var bool $isHome */
$base = $isHome ? '' : '/';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="theme-color" content="#060a1a">
  <meta name="color-scheme" content="dark">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <link rel="icon" href="<?= e(asset('images/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
  <script src="<?= e(asset('js/boot.js')) ?>"></script>
  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="/" aria-label="Rocket Inside, página inicial">
      <?= logo_mark('header') ?>
      <span class="brand-name">Rocket <strong>Inside</strong></span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal">
      <span class="sr-only">Abrir ou fechar o menu</span>
      <span class="nav-toggle-bars" aria-hidden="true"></span>
    </button>

    <nav class="nav" id="menu-principal" aria-label="Principal">
      <ul>
        <?php foreach ($content['nav'] as $anchor => $label): ?>
          <li><a href="<?= e($base . '#' . $anchor) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn-primary btn-small" href="<?= e($base) ?>#contato">Fale conosco</a>
    </nav>
  </div>
</header>
<main id="conteudo">
