<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Api;

use CamPhanHo\TiktokShop\Infrastructure\Http\HttpTransport;
use CamPhanHo\TiktokShop\Infrastructure\Http\RequestContext;

abstract class VersionedApi
{
    /** @var HttpTransport */
    protected $transport;

    public function __construct(HttpTransport $transport)
    {
        $this->transport = $transport;
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    protected function request(string $method, string $path, array $query = array(), array $body = array()): array
    {
        return $this->transport->send(new RequestContext($method, $path, $query, $body));
    }
}
