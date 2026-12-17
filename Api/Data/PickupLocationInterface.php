<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Api\Data;

interface PickupLocationInterface
{
    public const NAME = 'name';
    public const CONTACT_NAME = 'contact_name';
    public const LATITUDE = 'latitude';
    public const LONGITUDE = 'longitude';
    public const SOURCE_CODE = 'source_code';
    public const PICKUP_LOCATION_CODE = 'pickup_location_code';
    public const CITY = 'city';
    public const STREET = 'street';
    public const REGION = 'region';
    public const DESCRIPTION = 'description';
    public const POST_CODE = 'post_code';
    public const COUNTRY_ID = 'country_id';
    public const EMAIL = 'email';
    public const PHONE = 'phone';
    public const FAX = 'fax';
    public const URL = 'url';

    /**
     * @return string|null
     */
    public function getName(): ?string;

    /**
     * @return string|null
     */
    public function getContactName(): ?string;

    /**
     * @return float|null
     */
    public function getLatitude(): ?float;

    /**
     * @return float|null
     */
    public function getLongitude(): ?float;

    /**
     * @return string|null
     */
    public function getSourceCode(): ?string;

    /**
     * @return string|null
     */
    public function getPickupLocationCode(): ?string;

    /**
     * @return string|null
     */
    public function getCity(): ?string;

    /**
     * @return string|null
     */
    public function getStreet(): ?string;

    /**
     * @return string|null
     */
    public function getRegion(): ?string;

    /**
     * @return string|null
     */
    public function getDescription(): ?string;

    /**
     * @return string|null
     */
    public function getPostCode(): ?string;

    /**
     * @return string|null
     */
    public function getCountryId(): ?string;

    /**
     * @return string|null
     */
    public function getEmail(): ?string;

    /**
     * @return string|null
     */
    public function getPhone(): ?string;

    /**
     * @return string|null
     */
    public function getFax(): ?string;

    /**
     * @return string|null
     */
    public function getUrl(): ?string;
}
