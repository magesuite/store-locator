<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Plugin\MageSuite\StoreLocator\Model\Import\Source;

class FlushPickupLocationsCacheAfterImport
{
    public function __construct(
        protected \MageSuite\StoreLocator\Model\Cache\PickupLocationsCache $cache
    ) {
    }

    public function afterImportData(\MageSuite\StoreLocator\Model\Import\Source $subject, bool $result): bool
    {
        $this->cache->flush();

        return $result;
    }
}
