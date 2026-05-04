<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Auth;

use CamPhanHo\TiktokShop\Config\ClientConfig;
use CamPhanHo\TiktokShop\Config\Credentials;

final class AccessTokenTool
{
    private const AUTH_BASE_URI = 'https://auth.tiktok-shops.com';
    private const AUTHORIZATION_URL = 'https://services.tiktokshops.com/open/authorize';

    /** @return array<string, mixed> */
    public static function getAccessToken(string $appKey, string $appSecret, string $authCode): array
    {
        return self::tokenClient($appKey, $appSecret)->getAccessToken($authCode);
    }

    /** @return array<string, mixed> */
    public static function refreshToken(string $appKey, string $appSecret, string $refreshToken): array
    {
        return self::tokenClient($appKey, $appSecret)->refreshToken($refreshToken);
    }

    public static function buildAuthorizationUrl(string $appKey, string $redirectUri, ?string $state = null): string
    {
        $query = array(
            'app_key' => $appKey,
            'redirect_uri' => $redirectUri,
        );

        if ($state !== null && $state !== '') {
            $query['state'] = $state;
        }

        return self::AUTHORIZATION_URL . '?' . http_build_query($query);
    }

    /** @return array<string, mixed> */
    public static function getAuthorizedShops(string $appKey, string $appSecret, string $accessToken): array
    {
        return self::tokenClient($appKey, $appSecret, $accessToken)->getAuthorizedShops();
    }

    /** @return array<string, mixed>|null */
    public static function getAuthorizedShop(string $appKey, string $appSecret, string $accessToken, ?string $shopCipher = null, ?int $shopId = null): ?array
    {
        return self::tokenClient($appKey, $appSecret, $accessToken)->getAuthorizedShop($shopCipher, $shopId);
    }

    private static function tokenClient(string $appKey, string $appSecret, ?string $accessToken = null): AccessToken
    {
        return new AccessToken(new ClientConfig(new Credentials($appKey, $appSecret), self::AUTH_BASE_URI, $accessToken));
    }
}
