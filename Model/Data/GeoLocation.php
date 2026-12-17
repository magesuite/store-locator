<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Data;

class GeoLocation extends \Magento\Framework\Api\AbstractSimpleObject implements \MageSuite\StoreLocator\Api\Data\GeoLocationInterface
{
    public function getLatitude(): ?float
    {
        $latitude = $this->_get(self::LATITUDE);

        return $latitude === null ? null : (float)$latitude;
    }

    public function getLongitude(): ?float
    {
        $longitude = $this->_get(self::LONGITUDE);

        return $longitude === null ? null : (float)$longitude;
    }
}
