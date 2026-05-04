<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Auth;

use CamPhanHo\TiktokShop\Config\ClientConfig;
use CamPhanHo\TiktokShop\Infrastructure\Auth\RequestSigner;
use CamPhanHo\TiktokShop\Infrastructure\Http\HttpTransport;
use CamPhanHo\TiktokShop\Infrastructure\Http\RequestContext;

final class AccessToken
{
    /** @var HttpTransport */
    private $transport;

    public function __construct(ClientConfig $config, ?\GuzzleHttp\ClientInterface $client = null)
    {
        $this->transport = new HttpTransport($config, new RequestSigner($config->credentials()), $client);
    }

    /**
     * @return array<string, mixed>
     */
    public function getAccessToken(string $authCode): array
    {
        return $this->transport->send(new RequestContext('GET', '/authorization/202309/token/get', array(
            'auth_code' => $authCode,
            'grant_type' => 'authorized_code',
        )));
    }

    /**
     * @return array<string, mixed>
     */
    public function refreshToken(string $refreshToken): array
    {
        return $this->transport->send(new RequestContext('GET', '/authorization/202309/token/refresh', array(
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        )));
    }

    /**
     * @return array<string, mixed>
     */
    public function getAuthorizedShops(): array
    {
        return $this->transport->send(new RequestContext('GET', '/authorization/202309/shops'));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getAuthorizedShop(?string $shopCipher = null, ?int $shopId = null): ?array
    {
        $response = $this->getAuthorizedShops();
        $shops = $response['data']['shops'] ?? array();
        if (!is_array($shops)) {
            return null;
        }

        foreach ($shops as $shop) {
            if (!is_array($shop)) {
                continue;
            }

            if ($shopCipher !== null && ($shop['shop_cipher'] ?? null) === $shopCipher) {
                return $shop;
            }

            if ($shopId !== null && (int) ($shop['id'] ?? 0) === $shopId) {
                return $shop;
            }
        }

        if ($shopCipher !== null || $shopId !== null) {
            return null;
        }

        return $shops[0] ?? null;
    }
}
