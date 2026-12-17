<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Observer;

class FlushPickupLocationsCacheOnConfigChange implements \Magento\Framework\Event\ObserverInterface
{
    public function __construct(
        protected \MageSuite\StoreLocator\Model\Cache\PickupLocationsCache $cache
    ) {
    }

    public function execute(\Magento\Framework\Event\Observer $observer): void
    {
        $changedPaths = (array)$observer->getEvent()->getChangedPaths();

        $watchedPaths = [
            \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_SOURCE_PATH,
            \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_AVAILABILITY_MODE_PATH
        ];

        if (empty(array_intersect($watchedPaths, $changedPaths))) {
            return;
        }

        $this->cache->flush();
    }
}
