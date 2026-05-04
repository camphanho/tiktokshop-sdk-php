<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Config;

final class ClientConfig
{
    /** @var Credentials */
    private $credentials;

    /** @var string */
    private $baseUri;

    /** @var string|null */
    private $accessToken;

    /** @var string|null */
    private $shopCipher;

    public function __construct(Credentials $credentials, ?string $baseUri = null, ?string $accessToken = null, ?string $shopCipher = null)
    {
        $this->credentials = $credentials;
        $this->baseUri = $baseUri ?: 'https://open-api.tiktokglobalshop.com';
        $this->accessToken = $accessToken;
        $this->shopCipher = $shopCipher;
    }

    public function credentials(): Credentials
    {
        return $this->credentials;
    }

    public function baseUri(): string
    {
        return rtrim($this->baseUri, '/');
    }

    public function accessToken(): ?string
    {
        return $this->accessToken;
    }

    public function shopCipher(): ?string
    {
        return $this->shopCipher;
    }

    public function withAccessToken(?string $accessToken): self
    {
        return new self($this->credentials, $this->baseUri, $accessToken, $this->shopCipher);
    }

    public function withShopCipher(?string $shopCipher): self
    {
        return new self($this->credentials, $this->baseUri, $this->accessToken, $shopCipher);
    }
}
