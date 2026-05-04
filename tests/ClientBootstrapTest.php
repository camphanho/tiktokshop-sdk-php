<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Tests;

use CamPhanHo\TiktokShop\TikTokShopClient;
use PHPUnit\Framework\TestCase;

final class ClientBootstrapTest extends TestCase
{
    public function testClientBootstrapsWithoutLegacyResourceBase(): void
    {
        $client = new TikTokShopClient('app-key', 'app-secret');

        $this->assertInstanceOf(TikTokShopClient::class, $client);
        $this->assertTrue(method_exists($client, 'api'));
    }

    public function testClientBuildsSellerAuthorizationUrl(): void
    {
        $client = new TikTokShopClient('app-key', 'app-secret');

        $url = $client->authorizationUrl('https://example.com/callback', 'seller-state');

        $this->assertSame(
            'https://services.tiktokshops.com/open/authorize?app_key=app-key&redirect_uri=https%3A%2F%2Fexample.com%2Fcallback&state=seller-state',
            $url
        );
    }

    public function testClientRefreshAccessTokenHelperExists(): void
    {
        $client = new TikTokShopClient('app-key', 'app-secret');

        $this->assertTrue(method_exists($client, 'refreshAccessToken'));
    }
}
