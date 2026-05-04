<?php

declare(strict_types=1);

namespace CamPhanHo\TiktokShop\Api;

final class authorizationV202403Api extends VersionedApi
{
    /**
     * @return array<string, mixed>
     */
    public function deauthorizeShop(string $shopCipher): array
    {
        return $this->request('DELETE', '/authorization/202403/shops', array(
            'shop_cipher' => $shopCipher,
        ));
    }
}
