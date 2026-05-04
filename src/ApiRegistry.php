<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop;

use CamPhanHo\TiktokShop\Infrastructure\Http\HttpTransport;
use InvalidArgumentException;

final class ApiRegistry
{
    /** @var HttpTransport */
    private $transport;

    public function __construct(HttpTransport $transport)
    {
        $this->transport = $transport;
    }

    public function __call(string $name, array $arguments)
    {
        $className = 'CamPhanHo\\TiktokShop\\Api\\' . $name . 'Api';
        if (!class_exists($className)) {
            throw new InvalidArgumentException('Unknown API registry method: ' . $name);
        }

        return new $className($this->transport);
    }
}
