<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Api;

final class authorizationV202401Api extends VersionedApi
{
    /**
     * @return array<string, mixed>
     */
    public function getWidgetToken(?int $shopId = null): array
    {
        $query = array();
        if ($shopId !== null) {
            $query['shop_id'] = $shopId;
        }

        return $this->request('GET', '/authorization/202401/widget_token', $query);
    }
}
