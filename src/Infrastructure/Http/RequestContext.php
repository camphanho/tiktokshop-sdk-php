<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Infrastructure\Http;

final class RequestContext
{
    /** @var string */
    public $method;

    /** @var string */
    public $path;

    /** @var array<string, mixed> */
    public $query;

    /** @var array<string, mixed> */
    public $body;

    /** @var array<string, string> */
    public $headers;

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $body
     * @param array<string, string> $headers
     */
    public function __construct(string $method, string $path, array $query = array(), array $body = array(), array $headers = array())
    {
        $this->method = strtoupper($method);
        $this->path = '/' . ltrim($path, '/');
        $this->query = $query;
        $this->body = $body;
        $this->headers = $headers;
    }
}
