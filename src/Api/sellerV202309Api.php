<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Api;

final class sellerV202309Api extends VersionedApi
{
    /**
     * @return array<string, mixed>
     */
    public function getSellerPermissions(): array
    {
        return $this->request('GET', '/seller/202309/permissions');
    }

    /**
     * @return array<string, mixed>
     */
    public function getActiveShops(): array
    {
        return $this->request('GET', '/seller/202309/shops');
    }
}
