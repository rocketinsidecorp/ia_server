<section class="hero" id="inicio" aria-labelledby="hero-title">
  <canvas class="hero-canvas" aria-hidden="true"></canvas>
  <div class="hero-grid-bg" aria-hidden="true"></div>

  <div class="container hero-inner">
    <div class="hero-copy">
      <p class="eyebrow"><span class="dot" aria-hidden="true"></span>Software, IA e automação</p>
      <h1 id="hero-title">Transformamos ideias em tecnologia que <span class="gradient-text">gera resultados.</span></h1>
      <p class="lead">Projetamos e construímos sistemas sob medida, soluções com Inteligência Artificial e automações que tiram o trabalho repetitivo do caminho da sua equipe.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="#contato">Conversar sobre meu projeto <?= icon('arrow') ?></a>
        <a class="btn btn-ghost" href="#servicos">Conhecer os serviços</a>
      </div>
      <ul class="hero-points">
        <li><?= icon('check') ?> Escopo claro antes de construir</li>
        <li><?= icon('check') ?> Entregas em ciclos curtos</li>
        <li><?= icon('check') ?> Segurança desde a arquitetura</li>
      </ul>
    </div>

    <div class="hero-art">
      <svg viewBox="0 0 560 520" role="img" aria-labelledby="hero-art-title">
        <title id="hero-art-title">Ilustração de um foguete no centro de um sistema de serviços conectados: código, nuvem, dados e IA</title>
        <defs>
          <linearGradient id="h-accent" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#38a3ff"/>
            <stop offset="1" stop-color="#9b5cff"/>
          </linearGradient>
          <linearGradient id="h-panel" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#1a2352" stop-opacity=".92"/>
            <stop offset="1" stop-color="#0c1230" stop-opacity=".92"/>
          </linearGradient>
          <radialGradient id="h-glow">
            <stop offset="0" stop-color="#6d5cff" stop-opacity=".55"/>
            <stop offset="1" stop-color="#6d5cff" stop-opacity="0"/>
          </radialGradient>
        </defs>

        <circle cx="280" cy="260" r="230" fill="url(#h-glow)"/>

        <g fill="none" stroke="url(#h-accent)">
          <ellipse class="orbit" cx="280" cy="260" rx="232" ry="112" stroke-opacity=".55" stroke-width="1.2"/>
          <ellipse class="orbit orbit-reverse" cx="280" cy="260" rx="150" ry="218" stroke-opacity=".3" stroke-width="1.2"/>
          <path class="flow" d="M118 132 C190 150 196 208 232 232" stroke-width="2"/>
          <path class="flow" d="M452 150 C390 160 372 212 332 236" stroke-width="2"/>
          <path class="flow" d="M110 388 C176 380 204 326 238 298" stroke-width="2"/>
          <path class="flow" d="M446 392 C390 374 362 328 324 298" stroke-width="2"/>
        </g>

        <g class="core">
          <path d="M280 164 363 212v96l-83 48-83-48v-96Z" fill="url(#h-panel)" stroke="url(#h-accent)" stroke-width="2"/>
          <path d="M280 196c24 18 34 41 34 65l-11 34h-46l-11-34c0-24 10-47 34-65Z" fill="url(#h-accent)"/>
          <circle cx="280" cy="243" r="13" fill="#0a1029" stroke="#bfe4ff" stroke-width="3"/>
          <path d="m248 263-18 23v22l29-15M312 263l18 23v22l-29-15" fill="none" stroke="url(#h-accent)" stroke-width="6" stroke-linejoin="round"/>
          <path class="flame" d="M266 300h28l-14 34Z" fill="#7dd3fc"/>
        </g>

        <g class="float float-a">
          <rect x="44" y="84" width="148" height="92" rx="16" fill="url(#h-panel)" stroke="#5c6bc0" stroke-opacity=".5"/>
          <path d="m76 116-12 12 12 12M100 116l12 12-12 12M92 112l-8 32" fill="none" stroke="#7dd3fc" stroke-width="2.5" stroke-linecap="round"/>
          <path d="M126 114h42M126 130h30M126 146h38" stroke="#8b96c9" stroke-width="5" stroke-linecap="round"/>
        </g>

        <g class="float float-b">
          <rect x="390" y="92" width="128" height="104" rx="16" fill="url(#h-panel)" stroke="#5c6bc0" stroke-opacity=".5"/>
          <path d="M430 156h50a18 18 0 0 0 2-36 27 27 0 0 0-51-5 21 21 0 0 0-1 41Z" fill="none" stroke="url(#h-accent)" stroke-width="3" stroke-linejoin="round"/>
          <path d="M438 176h34" stroke="#8b96c9" stroke-width="5" stroke-linecap="round"/>
        </g>

        <g class="float float-c">
          <rect x="40" y="346" width="132" height="104" rx="16" fill="url(#h-panel)" stroke="#5c6bc0" stroke-opacity=".5"/>
          <g fill="none" stroke="#7dd3fc" stroke-width="2.5">
            <ellipse cx="106" cy="375" rx="28" ry="9"/>
            <path d="M78 375v38c0 5 13 9 28 9s28-4 28-9v-38M78 394c0 5 13 9 28 9s28-4 28-9"/>
          </g>
        </g>

        <g class="float float-d">
          <rect x="378" y="352" width="142" height="100" rx="16" fill="url(#h-panel)" stroke="#5c6bc0" stroke-opacity=".5"/>
          <g stroke="url(#h-accent)" stroke-width="2">
            <path d="m410 382 38 20-38 22M448 402l40-22M448 402l40 22" fill="none"/>
          </g>
          <g fill="#c4b5fd">
            <circle cx="410" cy="382" r="6"/><circle cx="410" cy="424" r="6"/><circle cx="448" cy="402" r="9"/>
            <circle cx="488" cy="380" r="6"/><circle cx="488" cy="424" r="6"/>
          </g>
        </g>

        <g fill="#7dd3fc">
          <circle class="twinkle" cx="280" cy="42" r="4"/>
          <circle class="twinkle twinkle-late" cx="512" cy="260" r="5"/>
          <circle class="twinkle" cx="52" cy="262" r="3.5"/>
          <circle class="twinkle twinkle-late" cx="296" cy="478" r="3"/>
        </g>
      </svg>
    </div>
  </div>
</section>
