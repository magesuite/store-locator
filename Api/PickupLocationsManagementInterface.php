<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Api;

interface PickupLocationsManagementInterface
{
    /**
     * Returns store pickup locations available in the current store scope.
     *
     * @return \MageSuite\StoreLocator\Api\Data\PickupLocationInterface[]
     */
    public function getList(): array;
}
