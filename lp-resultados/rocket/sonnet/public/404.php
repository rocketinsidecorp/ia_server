<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

http_response_code(404);

$content = content();
$pageTitle = 'Página não encontrada | Rocket Inside';
$pageDescription = 'A página procurada não existe.';
$isHome = false;

require APP_ROOT . '/templates/header.php';
?>
<section class="section legal">
  <div class="container narrow">
    <p class="eyebrow">Erro 404</p>
    <h1>Esta rota saiu de órbita.</h1>
    <p class="muted">A página que você procura não existe ou mudou de endereço.</p>
    <p><a class="btn btn-primary" href="/">Voltar ao início</a></p>
  </div>
</section>
<?php
require APP_ROOT . '/templates/footer.php';
