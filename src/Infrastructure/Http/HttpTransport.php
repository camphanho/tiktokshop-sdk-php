<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Infrastructure\Http;

use CamPhanHo\TiktokShop\Config\ClientConfig;
use CamPhanHo\TiktokShop\Exception\ApiException;
use CamPhanHo\TiktokShop\Infrastructure\Auth\RequestSigner;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;

class HttpTransport
{
    /** @var ClientConfig */
    private $config;

    /** @var RequestSigner */
    private $signer;

    /** @var ClientInterface */
    private $client;

    public function __construct(ClientConfig $config, RequestSigner $signer, ?ClientInterface $client = null)
    {
        $this->config = $config;
        $this->signer = $signer;
        $this->client = $client ?: new GuzzleClient(array(
            'base_uri' => $config->baseUri() . '/',
            'http_errors' => false,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public function send(RequestContext $requestContext): array
    {
        $query = $requestContext->query;
        $query['app_key'] = $this->config->credentials()->appKey();
        $query['timestamp'] = $query['timestamp'] ?? time();

        if ($this->config->shopCipher() && !isset($query['shop_cipher'])) {
            $query['shop_cipher'] = $this->config->shopCipher();
        }

        $bodyJson = $requestContext->body ? json_encode($requestContext->body) : '';
        if ($bodyJson === false) {
            throw new ApiException('Unable to encode request body as JSON');
        }

        $query = $this->signer->sign($requestContext->path, $requestContext->method, $query, $bodyJson);
        $headers = array_merge(array('content-type' => 'application/json'), $requestContext->headers);

        if ($this->config->accessToken()) {
            $headers['x-tts-access-token'] = $this->config->accessToken();
        }

        $options = array(
            'query' => $query,
            'headers' => $headers,
        );

        if ($requestContext->method !== 'GET' && $requestContext->body) {
            $options['json'] = $requestContext->body;
        }

        try {
            $response = $this->client->request($requestContext->method, ltrim($requestContext->path, '/'), $options);
        } catch (GuzzleException $exception) {
            throw new ApiException($exception->getMessage(), (int) $exception->getCode(), $exception);
        }

        $payload = json_decode((string) $response->getBody(), true);
        if (!is_array($payload)) {
            throw new ApiException('Unable to decode API response');
        }

        if (isset($payload['code']) && $payload['code'] !== 0) {
            throw new ApiException((string) ($payload['message'] ?? 'TikTok Shop API request failed'), (int) $payload['code']);
        }

        return $payload;
    }
}
