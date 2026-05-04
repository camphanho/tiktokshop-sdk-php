<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Infrastructure\Auth;

use CamPhanHo\TiktokShop\Config\Credentials;

final class RequestSigner
{
    /** @var Credentials */
    private $credentials;

    public function __construct(Credentials $credentials)
    {
        $this->credentials = $credentials;
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public function sign(string $path, string $method, array $query, string $body = ''): array
    {
        unset($query['sign'], $query['access_token'], $query['x-tts-access-token']);
        ksort($query);

        $payload = $path;
        foreach ($query as $key => $value) {
            if (!is_array($value)) {
                $payload .= (string) $key . (string) $value;
            }
        }

        if (strtoupper($method) !== 'GET') {
            $payload .= $body;
        }

        $secret = $this->credentials->appSecret();
        $payload = $secret . $payload . $secret;
        $query['sign'] = hash_hmac('sha256', $payload, $secret);

        return $query;
    }
}
