<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

Security::startSession();
$csrfToken = Security::csrfToken();

// Result of a submission made without JavaScript.
$flash = is_array($_SESSION['flash'] ?? null) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);
session_write_close();

$content = content();

$requested = $_GET['servico'] ?? '';
$selectedService = is_string($requested) && isset($content['services'][$requested]) ? $requested : '';

$pageTitle = 'Rocket Inside | Engenharia de software e Inteligência Artificial';
$pageDescription = 'Software sob medida, Inteligência Artificial, automação de processos e transformação digital para empresas.';
$isHome = true;

require APP_ROOT . '/templates/header.php';
require APP_ROOT . '/templates/sections/hero.php';
require APP_ROOT . '/templates/sections/about.php';
require APP_ROOT . '/templates/sections/services.php';
require APP_ROOT . '/templates/sections/stack.php';
require APP_ROOT . '/templates/sections/process.php';
require APP_ROOT . '/templates/sections/portfolio.php';
require APP_ROOT . '/templates/sections/faq.php';
require APP_ROOT . '/templates/sections/contact.php';
require APP_ROOT . '/templates/footer.php';
