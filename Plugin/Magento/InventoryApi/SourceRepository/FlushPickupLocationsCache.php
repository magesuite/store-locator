<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Plugin\Magento\InventoryApi\SourceRepository;

class FlushPickupLocationsCache
{
    public function __construct(
        protected \MageSuite\StoreLocator\Model\Cache\PickupLocationsCache $cache
    ) {
    }

    public function afterSave(): void
    {
        $this->cache->flush();
    }
}
