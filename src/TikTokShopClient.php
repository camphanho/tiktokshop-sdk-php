<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop;

use CamPhanHo\TiktokShop\Auth\AccessToken;
use CamPhanHo\TiktokShop\Auth\AccessTokenTool;
use CamPhanHo\TiktokShop\Config\ClientConfig;
use CamPhanHo\TiktokShop\Config\Credentials;
use CamPhanHo\TiktokShop\Infrastructure\Auth\RequestSigner;
use CamPhanHo\TiktokShop\Infrastructure\Http\HttpTransport;

final class TikTokShopClient
{
    /** @var ClientConfig */
    private $config;

    /** @var HttpTransport */
    private $transport;

    public function __construct(string $appKey, string $appSecret, ?string $baseUri = null)
    {
        $this->config = new ClientConfig(new Credentials($appKey, $appSecret), $baseUri);
        $this->transport = new HttpTransport($this->config, new RequestSigner($this->config->credentials()));
    }

    private function __clone()
    {
    }

    public function withAccessToken(string $accessToken): self
    {
        $client = new self($this->config->credentials()->appKey(), $this->config->credentials()->appSecret(), $this->config->baseUri());
        $client->config = $this->config->withAccessToken($accessToken);
        $client->transport = new HttpTransport($client->config, new RequestSigner($client->config->credentials()));

        return $client;
    }

    public function withShopCipher(string $shopCipher): self
    {
        $client = new self($this->config->credentials()->appKey(), $this->config->credentials()->appSecret(), $this->config->baseUri());
        $client->config = $this->config->withShopCipher($shopCipher);
        $client->transport = new HttpTransport($client->config, new RequestSigner($client->config->credentials()));

        return $client;
    }

    public function authorizationUrl(string $redirectUri, ?string $state = null): string
    {
        return AccessTokenTool::buildAuthorizationUrl($this->config->credentials()->appKey(), $redirectUri, $state);
    }

    /** @return array<string, mixed> */
    public function exchangeToken(string $authCode): array
    {
        return $this->accessToken()->getAccessToken($authCode);
    }

    /** @return array<string, mixed> */
    public function refreshAccessToken(string $refreshToken): array
    {
        return $this->accessToken()->refreshToken($refreshToken);
    }

    /** @return array<string, mixed> */
    public function authorizedShops(): array
    {
        return $this->accessToken()->getAuthorizedShops();
    }

    /** @return array<string, mixed>|null */
    public function authorizedShop(?string $shopCipher = null, ?int $shopId = null): ?array
    {
        return $this->accessToken()->getAuthorizedShop($shopCipher, $shopId);
    }

    /** @return array<string, mixed> */
    public function widgetToken(?int $shopId = null): array
    {
        return $this->api()->authorizationV202401()->getWidgetToken($shopId);
    }

    /** @return array<string, mixed> */
    public function activeShops(): array
    {
        return $this->api()->sellerV202309()->getActiveShops();
    }

    /** @return array<string, mixed> */
    public function sellerPermissions(): array
    {
        return $this->api()->sellerV202309()->getSellerPermissions();
    }

    /** @return array<string, mixed> */
    public function deauthorizeShop(string $shopCipher): array
    {
        return $this->api()->authorizationV202403()->deauthorizeShop($shopCipher);
    }

    public function api(): ApiRegistry
    {
        return new ApiRegistry($this->transport);
    }

    public function config(): ClientConfig
    {
        return $this->config;
    }

    private function accessToken(): AccessToken
    {
        return new AccessToken($this->config);
    }
}
