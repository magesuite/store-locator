<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Api;

interface AddressLocationManagementInterface
{
    /**
     * Returns geographical coordinates of given address.
     *
     * @param string $query
     * @param string|null $country
     * @return \MageSuite\StoreLocator\Api\Data\GeoLocationInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get(string $query, ?string $country = null): \MageSuite\StoreLocator\Api\Data\GeoLocationInterface;
}
