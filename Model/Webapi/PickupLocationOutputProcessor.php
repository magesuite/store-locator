<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Webapi;

class PickupLocationOutputProcessor
{
    public function execute(\MageSuite\StoreLocator\Api\Data\PickupLocationInterface $pickupLocation, array $result): array
    {
        return [
            'name' => $pickupLocation->getName(),
            'contactName' => $pickupLocation->getContactName(),
            'latitude' => $pickupLocation->getLatitude(),
            'longitude' => $pickupLocation->getLongitude(),
            'sourceCode' => $pickupLocation->getSourceCode(),
            'pickupLocationCode' => $pickupLocation->getPickupLocationCode(),
            'city' => $pickupLocation->getCity(),
            'street' => $pickupLocation->getStreet(),
            'region' => $pickupLocation->getRegion(),
            'description' => $pickupLocation->getDescription(),
            'postCode' => $pickupLocation->getPostCode(),
            'countryId' => $pickupLocation->getCountryId(),
            'email' => $pickupLocation->getEmail(),
            'phone' => $pickupLocation->getPhone(),
            'fax' => $pickupLocation->getFax(),
            'url' => $pickupLocation->getUrl(),
        ];
    }
}
