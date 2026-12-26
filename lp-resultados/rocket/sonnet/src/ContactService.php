<?php

declare(strict_types=1);

final class ContactService
{
    public const HONEYPOT = 'ri_hp';
    public const POLICY_VERSION = '1.0';

    private const SUCCESS = 'Mensagem enviada com sucesso. Obrigado pelo contato! Responderemos pelo e-mail informado.';

    /**
     * @param list<string> $services
     * @param array{max:int, attempts:int, window:int} $limits
     */
    public function __construct(
        private readonly PDO $pdo,
        private readonly RateLimiter $limiter,
        private readonly array $services,
        private readonly array $limits,
    ) {
    }

    /** @return array{status:int, ok:bool, message:string, errors:array<string,string>, retry_after:int} */
    public function submit(array $input, string $clientKey): array
    {
        $retry = $this->limiter->hit('attempt', $clientKey, $this->limits['attempts'], $this->limits['window']);
        if ($retry > 0) {
            return $this->limited($retry);
        }

        // Bots fill the hidden field. Answer as if it worked and store nothing.
        if (($input[self::HONEYPOT] ?? '') !== '') {
            app_log('contact_honeypot');

            return $this->result(200, true, self::SUCCESS);
        }

        ['data' => $data, 'errors' => $errors] = Validator::contact($input, $this->services);
        if ($errors !== []) {
            app_log('contact_invalid', ['fields' => array_keys($errors)]);

            return $this->result(422, false, 'Revise os campos destacados e envie novamente.', $errors);
        }

        $retry = $this->limiter->hit('submission', $clientKey, $this->limits['max'], $this->limits['window']);
        if ($retry > 0) {
            return $this->limited($retry);
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO contacts (created_at, name, email, phone, company, service, message, consent, policy_version, ip_hash)
             VALUES (:created_at, :name, :email, :phone, :company, :service, :message, 1, :policy_version, :ip_hash)'
        );
        $statement->execute([
            ':created_at'     => gmdate('Y-m-d\TH:i:s\Z'),
            ':name'           => $data['name'],
            ':email'          => $data['email'],
            ':phone'          => $data['phone'],
            ':company'        => $data['company'],
            ':service'        => $data['service'],
            ':message'        => $data['message'],
            ':policy_version' => self::POLICY_VERSION,
            ':ip_hash'        => $clientKey,
        ]);

        app_log('contact_saved', ['id' => (int) $this->pdo->lastInsertId(), 'service' => $data['service']]);

        return $this->result(200, true, self::SUCCESS);
    }

    private function limited(int $retry): array
    {
        app_log('contact_rate_limited', ['retry_after' => $retry]);
        $minutes = (int) ceil($retry / 60);

        return $this->result(
            429,
            false,
            'Muitas tentativas em pouco tempo. Aguarde cerca de ' . $minutes . ' minuto(s) e tente novamente.',
            [],
            $retry
        );
    }

    private function result(int $status, bool $ok, string $message, array $errors = [], int $retryAfter = 0): array
    {
        return ['status' => $status, 'ok' => $ok, 'message' => $message, 'errors' => $errors, 'retry_after' => $retryAfter];
    }
}
