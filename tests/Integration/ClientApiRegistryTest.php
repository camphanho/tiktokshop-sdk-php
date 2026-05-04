<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Tests\Integration;

use CamPhanHo\TiktokShop\Api\analyticsV202405Api;
use CamPhanHo\TiktokShop\Api\authorizationV202309Api;
use CamPhanHo\TiktokShop\Api\authorizationV202401Api;
use CamPhanHo\TiktokShop\Api\authorizationV202403Api;
use CamPhanHo\TiktokShop\Api\productV202309Api;
use CamPhanHo\TiktokShop\Api\sellerV202309Api;
use CamPhanHo\TiktokShop\TikTokShopClient;
use PHPUnit\Framework\TestCase;

final class ClientApiRegistryTest extends TestCase
{
    public function testClientExposesVersionedApiThroughRegistry(): void
    {
        $client = new TikTokShopClient('app-key', 'secret');

        $this->assertInstanceOf(productV202309Api::class, $client->api()->productV202309());
        $this->assertInstanceOf(analyticsV202405Api::class, $client->api()->analyticsV202405());
        $this->assertInstanceOf(authorizationV202309Api::class, $client->api()->authorizationV202309());
        $this->assertInstanceOf(authorizationV202401Api::class, $client->api()->authorizationV202401());
        $this->assertInstanceOf(authorizationV202403Api::class, $client->api()->authorizationV202403());
        $this->assertInstanceOf(sellerV202309Api::class, $client->api()->sellerV202309());
    }

    public function testClientCanCarryAccessTokenAndShopCipher(): void
    {
        $client = (new TikTokShopClient('app-key', 'secret'))
            ->withAccessToken('token')
            ->withShopCipher('cipher');

        $this->assertSame('token', $client->config()->accessToken());
        $this->assertSame('cipher', $client->config()->shopCipher());
    }

    public function testClientExposesConvenienceAuthHelpers(): void
    {
        $client = new TikTokShopClient('app-key', 'secret');

        $this->assertTrue(method_exists($client, 'authorizationUrl'));
        $this->assertTrue(method_exists($client, 'exchangeToken'));
        $this->assertTrue(method_exists($client, 'refreshAccessToken'));
        $this->assertTrue(method_exists($client, 'authorizedShops'));
        $this->assertTrue(method_exists($client, 'authorizedShop'));
        $this->assertTrue(method_exists($client, 'widgetToken'));
        $this->assertTrue(method_exists($client, 'activeShops'));
        $this->assertTrue(method_exists($client, 'sellerPermissions'));
        $this->assertTrue(method_exists($client, 'deauthorizeShop'));
    }
}
