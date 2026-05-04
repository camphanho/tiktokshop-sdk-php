<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Tests\Unit;

use CamPhanHo\TiktokShop\Config\Credentials;
use CamPhanHo\TiktokShop\Infrastructure\Auth\RequestSigner;
use PHPUnit\Framework\TestCase;

final class RequestSignerTest extends TestCase
{
    public function testSignerAddsExpectedSignatureParameter(): void
    {
        $signer = new RequestSigner(new Credentials('app-key', 'secret'));

        $signed = $signer->sign('/product/202309/products/search', 'POST', array('app_key' => 'app-key'), '{"page_size":10}');

        $this->assertArrayHasKey('sign', $signed);
        $this->assertNotSame('', $signed['sign']);
    }
}
