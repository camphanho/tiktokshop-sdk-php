<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Tests;

use CamPhanHo\TiktokShop\Auth\AccessTokenTool;
use CamPhanHo\TiktokShop\TikTokShopClient;
use PHPUnit\Framework\TestCase;

final class ReadmeUsageTest extends TestCase
{
    public function testReadmeClientExampleIsExecutable(): void
    {
        $client = new TikTokShopClient('app-key', 'app-secret');
        $productApi = $client->withAccessToken('token')->api()->productV202309();

        $this->assertTrue(method_exists($productApi, 'productsSearch'));
        $this->assertTrue(method_exists($client, 'authorizationUrl'));
        $this->assertTrue(method_exists($client, 'exchangeToken'));
        $this->assertTrue(method_exists($client, 'refreshAccessToken'));
        $this->assertTrue(method_exists($client, 'authorizedShops'));
        $this->assertTrue(method_exists($client, 'authorizedShop'));
        $this->assertTrue(method_exists($client, 'widgetToken'));
        $this->assertTrue(method_exists($client, 'activeShops'));
        $this->assertTrue(method_exists($client, 'sellerPermissions'));
        $this->assertTrue(method_exists($client, 'deauthorizeShop'));
        $this->assertTrue(method_exists(AccessTokenTool::class, 'buildAuthorizationUrl'));
    }
}
