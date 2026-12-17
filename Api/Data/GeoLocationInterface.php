<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Api\Data;

interface GeoLocationInterface
{
    public const LATITUDE = 'latitude';
    public const LONGITUDE = 'longitude';

    /**
     * @return float|null
     */
    public function getLatitude(): ?float;

    /**
     * @return float|null
     */
    public function getLongitude(): ?float;
}
