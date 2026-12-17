<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Plugin\Magento\InventorySalesApi\Model\ReplaceSalesChannelsForStock;

class FlushPickupLocationsCache
{
    public function __construct(
        protected \MageSuite\StoreLocator\Model\Cache\PickupLocationsCache $cache
    ) {
    }

    public function afterExecute(): void
    {
        $this->cache->flush();
    }
}
