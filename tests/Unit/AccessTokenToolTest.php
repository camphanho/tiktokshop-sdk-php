<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Tests\Unit;

use CamPhanHo\TiktokShop\Auth\AccessToken;
use CamPhanHo\TiktokShop\Auth\AccessTokenTool;
use CamPhanHo\TiktokShop\Config\ClientConfig;
use CamPhanHo\TiktokShop\Config\Credentials;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

final class AccessTokenToolTest extends TestCase
{
    public function testStaticHelperMethodsExist(): void
    {
        $this->assertTrue(method_exists(AccessTokenTool::class, 'getAccessToken'));
        $this->assertTrue(method_exists(AccessTokenTool::class, 'refreshToken'));
        $this->assertTrue(method_exists(AccessTokenTool::class, 'buildAuthorizationUrl'));
        $this->assertTrue(method_exists(AccessTokenTool::class, 'getAuthorizedShops'));
        $this->assertTrue(method_exists(AccessTokenTool::class, 'getAuthorizedShop'));
    }

    public function testBuildAuthorizationUrlEncodesRedirectUriAndState(): void
    {
        $url = AccessTokenTool::buildAuthorizationUrl('app-key', 'https://example.com/callback', 'seller-state');

        $this->assertSame(
            'https://services.tiktokshops.com/open/authorize?app_key=app-key&redirect_uri=https%3A%2F%2Fexample.com%2Fcallback&state=seller-state',
            $url
        );
    }

    public function testAccessTokenReturnsFirstAuthorizedShopByDefault(): void
    {
        $tool = $this->accessTokenWithPayload(array(
            'data' => array(
                'shops' => array(
                    array('id' => '1001', 'shop_cipher' => 'cipher-1', 'name' => 'First Shop'),
                    array('id' => '1002', 'shop_cipher' => 'cipher-2', 'name' => 'Second Shop'),
                ),
            ),
        ));

        $shop = $tool->getAuthorizedShop();

        $this->assertSame('cipher-1', $shop['shop_cipher']);
    }

    public function testAccessTokenFindsAuthorizedShopByCipher(): void
    {
        $tool = $this->accessTokenWithPayload(array(
            'data' => array(
                'shops' => array(
                    array('id' => '1001', 'shop_cipher' => 'cipher-1'),
                    array('id' => '1002', 'shop_cipher' => 'cipher-2'),
                ),
            ),
        ));

        $shop = $tool->getAuthorizedShop('cipher-2');

        $this->assertSame('1002', $shop['id']);
    }

    public function testAccessTokenFindsAuthorizedShopById(): void
    {
        $tool = $this->accessTokenWithPayload(array(
            'data' => array(
                'shops' => array(
                    array('id' => '1001', 'shop_cipher' => 'cipher-1'),
                    array('id' => '1002', 'shop_cipher' => 'cipher-2'),
                ),
            ),
        ));

        $shop = $tool->getAuthorizedShop(null, 1002);

        $this->assertSame('cipher-2', $shop['shop_cipher']);
    }

    public function testAccessTokenReturnsNullWhenExplicitShopSelectorDoesNotMatch(): void
    {
        $tool = $this->accessTokenWithPayload(array(
            'data' => array(
                'shops' => array(
                    array('id' => '1001', 'shop_cipher' => 'cipher-1'),
                ),
            ),
        ));

        $this->assertNull($tool->getAuthorizedShop('missing-cipher'));
        $this->assertNull($tool->getAuthorizedShop(null, 9999));
    }

    public function testAccessTokenReturnsNullWhenAuthorizedShopListIsInvalid(): void
    {
        $tool = $this->accessTokenWithPayload(array(
            'data' => array(
                'shops' => 'invalid',
            ),
        ));

        $this->assertNull($tool->getAuthorizedShop());
    }

    public function testAccessTokenSendsExpectedQueryForAccessTokenExchange(): void
    {
        $history = array();
        $tool = $this->accessTokenWithPayload(array('data' => array()), $history);

        $tool->getAccessToken('auth-code');

        $query = $history[0][2]['query'];
        $this->assertSame('auth-code', $query['auth_code']);
        $this->assertSame('authorized_code', $query['grant_type']);
    }

    public function testAccessTokenSendsExpectedQueryForRefreshToken(): void
    {
        $history = array();
        $tool = $this->accessTokenWithPayload(array('data' => array()), $history);

        $tool->refreshToken('refresh-token');

        $query = $history[0][2]['query'];
        $this->assertSame('refresh-token', $query['refresh_token']);
        $this->assertSame('refresh_token', $query['grant_type']);
    }

    /**
     * @param array<int, array{0:string,1:string,2:array<string,mixed>}> $history
     */
    private function accessTokenWithPayload(array $payload, array &$history = array()): AccessToken
    {
        $client = new class($payload, $history) implements ClientInterface {
            /** @var array<string, mixed> */
            private $payload;

            /** @var array<int, array{0:string,1:string,2:array<string,mixed>}> */
            private $history;

            /**
             * @param array<string, mixed> $payload
             * @param array<int, array{0:string,1:string,2:array<string,mixed>}> $history
             */
            public function __construct(array $payload, array &$history)
            {
                $this->payload = $payload;
                $this->history = &$history;
            }

            public function send(\Psr\Http\Message\RequestInterface $request, array $options = array()): \Psr\Http\Message\ResponseInterface
            {
                throw new \BadMethodCallException('Not used');
            }

            public function sendAsync(\Psr\Http\Message\RequestInterface $request, array $options = array()): \GuzzleHttp\Promise\PromiseInterface
            {
                throw new \BadMethodCallException('Not used');
            }

            public function request($method, $uri = '', array $options = array()): \Psr\Http\Message\ResponseInterface
            {
                $this->history[] = array((string) $method, (string) $uri, $options);

                return new Response(200, array(), json_encode(array(
                    'code' => 0,
                    'message' => 'success',
                    'data' => $this->payload['data'] ?? array(),
                )));
            }

            public function requestAsync($method, $uri = '', array $options = array()): \GuzzleHttp\Promise\PromiseInterface
            {
                throw new \BadMethodCallException('Not used');
            }

            public function getConfig($option = null)
            {
                return null;
            }
        };

        return new AccessToken(
            new ClientConfig(new Credentials('app-key', 'app-secret'), 'https://auth.tiktok-shops.com', 'access-token'),
            $client
        );
    }
}
