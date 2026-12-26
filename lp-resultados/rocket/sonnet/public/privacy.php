<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$content = content();
$pageTitle = 'Política de Privacidade | Rocket Inside';
$pageDescription = 'Como a Rocket Inside trata os dados enviados pelo formulário de contato.';
$isHome = false;

require APP_ROOT . '/templates/header.php';
?>
<article class="section legal">
  <div class="container narrow">
    <p class="eyebrow">Privacidade</p>
    <h1>Política de Privacidade</h1>
    <p class="muted">Versão <?= e(ContactService::POLICY_VERSION) ?>. Aplica-se a este site e ao seu formulário de contato.</p>

    <h2>1. Quais dados coletamos</h2>
    <p>Somente o que você preenche no formulário: nome completo, e-mail, telefone (opcional), empresa (opcional), serviço de interesse e mensagem, além do registro de que você aceitou esta política e da data do envio.</p>

    <h2>2. Para que usamos</h2>
    <p>Para responder ao seu contato, entender a necessidade apresentada e preparar uma proposta. A base legal é o seu consentimento e os procedimentos preliminares a um possível contrato, conforme a Lei Geral de Proteção de Dados (Lei nº 13.709/2018).</p>

    <h2>3. Dados técnicos e cookies</h2>
    <p>Usamos um único cookie de sessão, estritamente necessário para proteger o formulário contra envios falsificados. Não há cookies de publicidade nem ferramentas de análise de terceiros.</p>
    <p>Para conter abusos, o banco de dados guarda um código derivado do seu endereço IP, e não o endereço em si. Os registros técnicos do servidor podem conter o endereço IP e a página acessada, por tempo limitado.</p>

    <h2>4. Armazenamento e compartilhamento</h2>
    <p>Os dados ficam em um banco de dados no servidor que hospeda este site, fora da área pública. Não vendemos nem compartilhamos essas informações para fins de marketing.</p>

    <h2>5. Por quanto tempo</h2>
    <p>Mantemos os dados enquanto forem necessários para atender o contato e cumprir obrigações legais. Você pode pedir a exclusão a qualquer momento.</p>

    <h2>6. Seus direitos</h2>
    <p>Você pode solicitar confirmação de tratamento, acesso, correção, anonimização, portabilidade, exclusão e revogação do consentimento. Para isso, envie uma mensagem pelo <a href="/?#contato">formulário de contato</a>, escolhendo "Outro assunto" e mencionando "LGPD".</p>

    <p><a class="btn btn-ghost" href="/">Voltar ao início</a></p>
  </div>
</article>
<?php
require APP_ROOT . '/templates/footer.php';
