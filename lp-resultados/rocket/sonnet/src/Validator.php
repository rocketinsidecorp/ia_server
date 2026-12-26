<?php

declare(strict_types=1);

final class Validator
{
    public const FIELDS = ['name', 'email', 'phone', 'company', 'service', 'message', 'consent'];

    /**
     * @param list<string> $services allowed service keys
     * @return array{data: array<string,string>, errors: array<string,string>}
     */
    public static function contact(array $input, array $services): array
    {
        $data = [];
        $errors = [];

        foreach (self::FIELDS as $field) {
            // Arrays and other non-string values are treated as empty.
            $value = $input[$field] ?? '';
            $value = is_string($value) ? $value : '';

            if (!mb_check_encoding($value, 'UTF-8')) {
                $errors[$field] = 'O texto contém caracteres inválidos.';
                $value = '';
            }

            $data[$field] = trim(str_replace(["\r\n", "\r"], "\n", $value));
        }

        // Single-line fields must not carry control characters.
        foreach (['name', 'email', 'phone', 'company'] as $field) {
            if (preg_match('/[\x00-\x1F\x7F]/', $data[$field]) === 1) {
                $errors[$field] = 'O texto contém caracteres inválidos.';
            }
        }
        if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $data['message']) === 1) {
            $errors['message'] = 'O texto contém caracteres inválidos.';
        }

        $length = static fn (string $field): int => mb_strlen($data[$field], 'UTF-8');

        if ($data['name'] === '') {
            $errors['name'] ??= 'Informe seu nome completo.';
        } elseif ($length('name') < 3 || $length('name') > 100 || preg_match('/\p{L}{2,}/u', $data['name']) !== 1) {
            $errors['name'] ??= 'Informe um nome válido, com 3 a 100 caracteres.';
        }

        if ($data['email'] === '') {
            $errors['email'] ??= 'Informe seu e-mail.';
        } elseif (strlen($data['email']) > 254 || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] ??= 'Informe um e-mail válido, como nome@empresa.com.br.';
        }

        if ($data['phone'] !== '') {
            $digits = strlen((string) preg_replace('/\D/', '', $data['phone']));
            if (preg_match('/^[0-9 ()+.\-]{8,25}$/', $data['phone']) !== 1 || $digits < 8 || $digits > 15) {
                $errors['phone'] ??= 'Informe um telefone válido, com DDD.';
            }
        }

        if ($length('company') > 120) {
            $errors['company'] ??= 'Use no máximo 120 caracteres.';
        }

        if ($data['service'] === '') {
            $errors['service'] ??= 'Selecione o serviço de interesse.';
        } elseif (!in_array($data['service'], $services, true)) {
            $errors['service'] ??= 'Selecione uma opção da lista.';
        }

        if ($data['message'] === '') {
            $errors['message'] ??= 'Escreva sua mensagem.';
        } elseif ($length('message') < 10 || $length('message') > 2000) {
            $errors['message'] ??= 'A mensagem deve ter entre 10 e 2000 caracteres.';
        }

        if ($data['consent'] !== '1') {
            $errors['consent'] = 'É preciso aceitar a Política de Privacidade.';
        }

        return ['data' => $data, 'errors' => $errors];
    }
}
