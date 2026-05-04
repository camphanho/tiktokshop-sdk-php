<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Api;

final class productV202309Api extends VersionedApi
{
    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function productsSearch(array $payload): array
    {
        return $this->request('POST', '/product/202309/products/search', array(), $payload);
    }
}
