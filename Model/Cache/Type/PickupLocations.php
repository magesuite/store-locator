<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Cache\Type;

class PickupLocations extends \Magento\Framework\Cache\Frontend\Decorator\TagScope
{
    public const TYPE_IDENTIFIER = 'store_pickup_locations';

    public const CACHE_TAG = 'STORE_PICKUP_LOCATIONS';

    public function __construct(\Magento\Framework\App\Cache\Type\FrontendPool $cacheFrontendPool)
    {
        parent::__construct($cacheFrontendPool->get(self::TYPE_IDENTIFIER), self::CACHE_TAG);
    }
}
