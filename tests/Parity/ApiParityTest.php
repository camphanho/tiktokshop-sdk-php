<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Tests\Parity;

use PHPUnit\Framework\TestCase;

final class ApiParityTest extends TestCase
{
    public function testPhpApiRegistryMatchesNodeApiFiles(): void
    {
        $nodeFiles = glob(__DIR__ . '/../../nodejs_sdk/api/*Api.ts');
        $phpFiles = glob(__DIR__ . '/../../src/Api/*Api.php');

        $nodeNames = array_map(static function (string $file): string {
            return basename($file, '.ts');
        }, $nodeFiles ?: array());

        $phpNames = array_filter(array_map(static function (string $file): string {
            return basename($file, '.php');
        }, $phpFiles ?: array()), static function (string $name): bool {
            return $name !== 'VersionedApi';
        });

        sort($nodeNames);
        sort($phpNames);

        $this->assertSame($nodeNames, $phpNames);
    }
}
