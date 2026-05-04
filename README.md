# TikTok Shop SDK for PHP

A PHP-first SDK for TikTok Shop APIs with versioned API classes generated to track the API surface in `nodejs_sdk/`.

## Requirements

- PHP 7.2+
- Composer

## Installation

```bash
composer require camphanho/tiktokshop-sdk-php
```

## Package namespace

```php
use CamPhanHo\TiktokShop\TikTokShopClient;
```

## Quick start

Create a client with your app credentials:

```php
use CamPhanHo\TiktokShop\TikTokShopClient;

$client = new TikTokShopClient('your-app-key', 'your-app-secret');
```

Attach an access token when calling authenticated APIs:

```php
$client = $client->withAccessToken('your-access-token');
```

Attach a shop cipher when the endpoint requires it:

```php
$client = $client->withShopCipher('your-shop-cipher');
```

## Call a versioned API

The public API surface is exposed through `api()` and versioned methods that map to generated API classes.

```php
$productApi = $client->api()->productV202309();

$result = $productApi->productsSearch([
    'page_size' => 10,
]);
```

## Authorization and token helpers

Build seller authorization URL, exchange code for token, refresh token, fetch authorized shops, request widget token, inspect active shops, inspect seller permissions, and deauthorize shops with PHP-first helpers.

```php
$authorizedClient = $client->withAccessToken('your-access-token');

$authorizeUrl = $client->authorizationUrl('https://example.com/tiktok/callback', 'seller-state');

$token = $client->exchangeToken('authorization-code');
$refresh = $client->refreshAccessToken('refresh-token');

$shops = $authorizedClient->authorizedShops();
$shop = $authorizedClient->authorizedShop();
$widgetToken = $authorizedClient->widgetToken();
$activeShops = $authorizedClient->activeShops();
$permissions = $authorizedClient->sellerPermissions();

$authorizedClient->deauthorizeShop('shop-cipher');
```

Static helpers remain available too:

```php
use CamPhanHo\TiktokShop\Auth\AccessTokenTool;

$authorizeUrl = AccessTokenTool::buildAuthorizationUrl(
    'your-app-key',
    'https://example.com/tiktok/callback',
    'seller-state'
);
```

## Generated API surface

Versioned API classes are generated under `src/Api/` from the Node SDK files in `nodejs_sdk/api/`.

Regenerate them with:

```bash
php build/generate-php-sdk.php
```

## Testing

Run the test suite with:

```bash
php vendor/bin/phpunit
```

## Project structure

- `src/TikTokShopClient.php` — root client entrypoint
- `src/ApiRegistry.php` — dynamic registry for versioned API classes
- `src/Config/` — credentials and client config
- `src/Infrastructure/` — signing and HTTP transport
- `src/Auth/` — token helper APIs
- `src/Api/` — generated versioned API classes

## Notes

- The package name is `camphanho/tiktokshop-sdk-php`.
- The PHP namespace remains `CamPhanHo\TiktokShop` for the current codebase.
- Generated API filenames intentionally match the Node SDK API filenames for parity checks.
