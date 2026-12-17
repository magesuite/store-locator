<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Webapi;

class GeoLocationOutputProcessor
{
    public function execute(\MageSuite\StoreLocator\Api\Data\GeoLocationInterface $geoLocation, array $result): array
    {
        return [
            'latitude' => $geoLocation->getLatitude(),
            'longitude' => $geoLocation->getLongitude(),
        ];
    }
}
