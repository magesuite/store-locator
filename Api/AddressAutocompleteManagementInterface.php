<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Api;

interface AddressAutocompleteManagementInterface
{
    /**
     * Returns address suggestions matching given query.
     *
     * @param string $query
     * @param string|null $country
     * @return \MageSuite\StoreLocator\Api\Data\PlaceInterface[]
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(string $query, ?string $country = null): array;
}
