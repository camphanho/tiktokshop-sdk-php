<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Api;

final class authorizationV202309Api extends VersionedApi
{
    /**
     * @return array<string, mixed>
     */
    public function getAuthorizedShops(): array
    {
        return $this->request('GET', '/authorization/202309/shops');
    }
}
