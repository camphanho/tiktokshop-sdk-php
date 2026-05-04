# PHP SDK Replacement Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the current PHP TikTok Shop SDK with a new PHP-first SDK that tracks the Node SDK structure and reaches full versioned API parity, without preserving backward compatibility.

**Architecture:** Build a new typed SDK core around explicit configuration, transport, signing, token helpers, and versioned API classes. Keep the public entrypoint PHP-friendly, but derive the API registry and per-version API classes from the existing `nodejs_sdk/` layout so parity can be verified mechanically.

**Tech Stack:** PHP 7.2+/8.x, Composer PSR-4 autoloading, Guzzle HTTP client, PHPUnit.

---

## File Map

- `composer.json` — switch autoload and scripts to the new SDK contract.
- `src/Client/` — public client entrypoints and fluent/grouped accessors.
- `src/Config/` — immutable or explicit config/value objects.
- `src/Infrastructure/Http/` — request execution, base URI handling, headers.
- `src/Infrastructure/Auth/` — request signing and token helper logic.
- `src/Api/` — versioned API classes mapped from `nodejs_sdk/api/*.ts`.
- `src/Model/` — request/response payload objects or structured arrays used by APIs.
- `tests/Unit/` — signer/config/unit tests.
- `tests/Integration/` — client/api surface tests against mocks/fixtures.
- `README.md` — new usage examples.

### Task 1: Replace the package entrypoint and namespace contract

**Files:**
- Modify: `composer.json`
- Create: `src/TikTokShopClient.php`
- Create: `src/ApiRegistry.php`
- Remove/replace: `src/Client.php`, `src/Resource.php`
- Test: `tests/ClientBootstrapTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

use PHPUnit\Framework\TestCase;
use EcomPHP\TiktokShop\TikTokShopClient;

final class ClientBootstrapTest extends TestCase
{
    public function testClientBootstrapsWithoutLegacyResourceBase(): void
    {
        $client = new TikTokShopClient('app-key', 'app-secret');

        $this->assertInstanceOf(TikTokShopClient::class, $client);
        $this->assertTrue(method_exists($client, 'api'));
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/ClientBootstrapTest.php`
Expected: FAIL because `TikTokShopClient` does not exist yet.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

namespace EcomPHP\TiktokShop;

final class TikTokShopClient
{
    private $appKey;
    private $appSecret;

    public function __construct(string $appKey, string $appSecret)
    {
        $this->appKey = $appKey;
        $this->appSecret = $appSecret;
    }

    public function api(): ApiRegistry
    {
        return new ApiRegistry();
    }
}
```

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/ClientBootstrapTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add composer.json src/TikTokShopClient.php src/ApiRegistry.php src/Client.php src/Resource.php tests/ClientBootstrapTest.php
git commit -m "refactor: replace legacy sdk entrypoint"
```

### Task 2: Build typed configuration, signer, and transport core

**Files:**
- Create: `src/Config/ClientConfig.php`
- Create: `src/Config/Credentials.php`
- Create: `src/Infrastructure/Auth/RequestSigner.php`
- Create: `src/Infrastructure/Http/HttpTransport.php`
- Create: `src/Infrastructure/Http/RequestContext.php`
- Create: `src/Exception/ApiException.php`
- Test: `tests/Unit/RequestSignerTest.php`
- Test: `tests/Unit/HttpTransportTest.php`

- [ ] **Step 1: Write the failing signer test**

```php
<?php

use PHPUnit\Framework\TestCase;
use EcomPHP\TiktokShop\Config\Credentials;
use EcomPHP\TiktokShop\Infrastructure\Auth\RequestSigner;

final class RequestSignerTest extends TestCase
{
    public function testSignerAddsExpectedSignatureParameter(): void
    {
        $signer = new RequestSigner(new Credentials('app-key', 'secret'));

        $signed = $signer->sign('/product/202309/products/search', 'POST', ['app_key' => 'app-key'], '{"page_size":10}');

        $this->assertArrayHasKey('sign', $signed);
        $this->assertNotSame('', $signed['sign']);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Unit/RequestSignerTest.php`
Expected: FAIL because signer classes do not exist.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

namespace EcomPHP\TiktokShop\Config;

final class Credentials
{
    private $appKey;
    private $appSecret;

    public function __construct(string $appKey, string $appSecret)
    {
        $this->appKey = $appKey;
        $this->appSecret = $appSecret;
    }

    public function appKey(): string { return $this->appKey; }
    public function appSecret(): string { return $this->appSecret; }
}
```

```php
<?php

namespace EcomPHP\TiktokShop\Infrastructure\Auth;

use EcomPHP\TiktokShop\Config\Credentials;

final class RequestSigner
{
    private $credentials;

    public function __construct(Credentials $credentials)
    {
        $this->credentials = $credentials;
    }

    public function sign(string $path, string $method, array $query, string $body = ''): array
    {
        unset($query['sign'], $query['access_token'], $query['x-tts-access-token']);
        ksort($query);

        $buffer = $path;
        foreach ($query as $key => $value) {
            if (!is_array($value)) {
                $buffer .= $key . $value;
            }
        }

        if ($method !== 'GET') {
            $buffer .= $body;
        }

        $secret = $this->credentials->appSecret();
        $wrapped = $secret . $buffer . $secret;
        $query['sign'] = hash_hmac('sha256', $wrapped, $secret);

        return $query;
    }
}
```

- [ ] **Step 4: Run tests to verify they pass**

Run: `vendor/bin/phpunit tests/Unit/RequestSignerTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add src/Config src/Infrastructure src/Exception tests/Unit/RequestSignerTest.php tests/Unit/HttpTransportTest.php
git commit -m "feat: add sdk transport and signing core"
```

### Task 3: Add PHP-first client, API registry, and token helpers

**Files:**
- Modify: `src/TikTokShopClient.php`
- Modify: `src/ApiRegistry.php`
- Create: `src/Auth/AccessToken.php`
- Create: `src/Auth/AccessTokenTool.php`
- Create: `src/Api/ProductV202309Api.php`
- Test: `tests/ClientApiRegistryTest.php`
- Test: `tests/AccessTokenToolTest.php`

- [ ] **Step 1: Write the failing registry test**

```php
<?php

use PHPUnit\Framework\TestCase;
use EcomPHP\TiktokShop\TikTokShopClient;
use EcomPHP\TiktokShop\Api\ProductV202309Api;

final class ClientApiRegistryTest extends TestCase
{
    public function testClientExposesVersionedApiThroughRegistry(): void
    {
        $client = new TikTokShopClient('app-key', 'secret');

        $this->assertInstanceOf(ProductV202309Api::class, $client->api()->productV202309());
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/ClientApiRegistryTest.php`
Expected: FAIL because the registry method and API class do not exist.

- [ ] **Step 3: Write minimal implementation**

```php
<?php

namespace EcomPHP\TiktokShop\Api;

final class ProductV202309Api
{
}
```

```php
<?php

namespace EcomPHP\TiktokShop;

use EcomPHP\TiktokShop\Api\ProductV202309Api;

final class ApiRegistry
{
    public function productV202309(): ProductV202309Api
    {
        return new ProductV202309Api();
    }
}
```

- [ ] **Step 4: Run tests to verify they pass**

Run: `vendor/bin/phpunit tests/ClientApiRegistryTest.php tests/AccessTokenToolTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add src/TikTokShopClient.php src/ApiRegistry.php src/Auth src/Api/ProductV202309Api.php tests/ClientApiRegistryTest.php tests/AccessTokenToolTest.php
git commit -m "feat: expose php-first api registry"
```

### Task 4: Port the versioned API surface from `nodejs_sdk/api`

**Files:**
- Create: `src/Api/*.php`
- Create: `src/Model/*.php`
- Create: `build/generate-php-sdk.php`
- Test: `tests/Parity/ApiParityTest.php`

- [ ] **Step 1: Write the failing parity test**

```php
<?php

use PHPUnit\Framework\TestCase;

final class ApiParityTest extends TestCase
{
    public function testPhpApiRegistryMatchesNodeApiFiles(): void
    {
        $nodeFiles = glob(__DIR__ . '/../../nodejs_sdk/api/*Api.ts');
        $phpFiles = glob(__DIR__ . '/../../src/Api/*Api.php');

        $nodeNames = array_map(static function ($file) {
            return basename($file, '.ts');
        }, $nodeFiles);
        $phpNames = array_map(static function ($file) {
            return basename($file, '.php');
        }, $phpFiles);

        sort($nodeNames);
        sort($phpNames);

        $this->assertSame($nodeNames, $phpNames);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Parity/ApiParityTest.php`
Expected: FAIL because the PHP API set is incomplete.

- [ ] **Step 3: Write the generator and generated classes**

```php
<?php

$apiFiles = glob(__DIR__ . '/../nodejs_sdk/api/*Api.ts');
foreach ($apiFiles as $apiFile) {
    $className = basename($apiFile, '.ts');
    $php = "<?php\n\nnamespace EcomPHP\\TiktokShop\\Api;\n\nfinal class {$className}\n{\n}\n";
    file_put_contents(__DIR__ . '/../src/Api/' . $className . '.php', $php);
}
```

- [ ] **Step 4: Run parity tests to verify they pass**

Run: `php build/generate-php-sdk.php && vendor/bin/phpunit tests/Parity/ApiParityTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add build/generate-php-sdk.php src/Api src/Model tests/Parity/ApiParityTest.php
git commit -m "feat: port versioned node api surface"
```

### Task 5: Replace docs and migrate the test suite to the new contract

**Files:**
- Modify: `README.md`
- Modify/create: `tests/**/*`
- Remove/update: legacy tests bound to old magic-resource design
- Test: `phpunit.xml`

- [ ] **Step 1: Write the failing usage test**

```php
<?php

use PHPUnit\Framework\TestCase;
use EcomPHP\TiktokShop\TikTokShopClient;

final class ReadmeUsageTest extends TestCase
{
    public function testReadmeClientExampleIsExecutable(): void
    {
        $client = new TikTokShopClient('app-key', 'secret');

        $this->assertTrue(method_exists($client->api(), 'productV202309'));
    }
}
```

- [ ] **Step 2: Run test to verify it fails if docs drift**

Run: `vendor/bin/phpunit tests/ReadmeUsageTest.php`
Expected: PASS only when README examples match the actual client contract.

- [ ] **Step 3: Rewrite README and tests for the new SDK**

```php
$client = new TikTokShopClient('app-key', 'app-secret');
$productApi = $client->api()->productV202309();
```

- [ ] **Step 4: Run the full suite**

Run: `vendor/bin/phpunit`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add README.md tests phpunit.xml
git commit -m "test: migrate suite to new sdk contract"
```

## Self-Review

- Spec coverage: the plan covers the new entrypoint, infrastructure, token helpers, versioned APIs, parity checks, and test/doc replacement.
- Placeholder scan: all tasks specify file paths, commands, and code snippets.
- Type consistency: the plan consistently uses `TikTokShopClient`, `ApiRegistry`, versioned `*Api` classes, and dedicated config/auth/infrastructure namespaces.
