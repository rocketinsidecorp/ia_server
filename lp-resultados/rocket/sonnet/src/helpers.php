<?php

declare(strict_types=1);

/** Escapes a value for HTML text and attribute contexts. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
}

/** Static asset URL with a cache-busting version. */
function asset(string $path): string
{
    $file = APP_ROOT . '/public/assets/' . $path;
    $version = is_file($file) ? (string) filemtime($file) : '1';

    return '/assets/' . $path . '?v=' . $version;
}

/** Page and section texts. */
function content(): array
{
    static $content = null;

    return $content ??= require __DIR__ . '/content.php';
}

/** Structured line in the container log. Never pass personal data here. */
function app_log(string $event, array $context = []): void
{
    $json = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    error_log('[rocket-inside] ' . $event . ' ' . ($json === false ? '{}' : $json));
}

/** Inline SVG icon (24x24, stroke based). */
function icon(string $name): string
{
    static $paths = [
        'code'     => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/>',
        'brain'    => '<rect x="7" y="7" width="10" height="10" rx="2.5"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/><circle cx="12" cy="12" r="1.6"/>',
        'flow'     => '<rect x="3" y="3" width="7" height="6" rx="1.5"/><rect x="14" y="15" width="7" height="6" rx="1.5"/><path d="M10 6h5a2.5 2.5 0 0 1 2.5 2.5V15M14 18H9a2.5 2.5 0 0 1-2.5-2.5V9"/>',
        'layers'   => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12.5 9 5 9-5M3 17l9 5 9-5"/>',
        'api'      => '<circle cx="5" cy="12" r="2.5"/><circle cx="19" cy="6" r="2.5"/><circle cx="19" cy="18" r="2.5"/><path d="m7.3 11 9.4-4M7.3 13l9.4 4"/>',
        'cloud'    => '<path d="M7 18.5h10a4 4 0 0 0 .6-7.95 5.75 5.75 0 0 0-11.1-1.1A4.6 4.6 0 0 0 7 18.5Z"/>',
        'mobile'   => '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 18.5h3"/>',
        'compass'  => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/>',
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'check'    => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'shield'   => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.1 7.5 9.5 4.3-1.4 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m9 12 2 2 4-4"/>',
        'target'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        'pulse'    => '<path d="M3 12h4l2.5-6 5 12 2.5-6h4"/>',
    ];

    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" '
        . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . ($paths[$name] ?? $paths['code'])
        . '</svg>';
}

/** Original Rocket Inside mark: a rocket inside a hexagonal shell. */
function logo_mark(string $id): string
{
    $g = 'logo-grad-' . $id;

    return '<svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
        . '<defs><linearGradient id="' . $g . '" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0" stop-color="#38a3ff"/><stop offset="1" stop-color="#9b5cff"/>'
        . '</linearGradient></defs>'
        . '<path d="M24 2.5 42.6 13.25v21.5L24 45.5 5.4 34.75v-21.5Z" fill="none" stroke="url(#' . $g . ')" stroke-width="2.4" stroke-linejoin="round"/>'
        . '<path d="M24 10c5.2 3.8 7.4 9 7.4 14.2L29 31.5h-10l-2.4-7.3C16.6 19 18.8 13.8 24 10Z" fill="url(#' . $g . ')"/>'
        . '<path d="m17 24.5-4 5v4.8l6.3-3.3M31 24.5l4 5v4.8L28.7 31" fill="none" stroke="url(#' . $g . ')" stroke-width="2" stroke-linejoin="round"/>'
        . '<circle cx="24" cy="20.5" r="3" fill="#070b1d"/>'
        . '<path d="M21.2 34h5.6L24 40Z" fill="#7dd3fc"/>'
        . '</svg>';
}
