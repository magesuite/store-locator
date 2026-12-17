<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Plugin\Magento\InventoryApi\StockRepository;

class FlushPickupLocationsCacheOnDelete
{
    public function __construct(
        protected \MageSuite\StoreLocator\Model\Cache\PickupLocationsCache $cache
    ) {
    }

    public function afterDeleteById(): void
    {
        $this->cache->flush();
    }
}
