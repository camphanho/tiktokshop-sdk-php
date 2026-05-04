<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Config;

final class Credentials
{
    /** @var string */
    private $appKey;

    /** @var string */
    private $appSecret;

    public function __construct(string $appKey, string $appSecret)
    {
        $this->appKey = $appKey;
        $this->appSecret = $appSecret;
    }

    public function appKey(): string
    {
        return $this->appKey;
    }

    public function appSecret(): string
    {
        return $this->appSecret;
    }
}
