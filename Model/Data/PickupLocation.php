<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Data;

class PickupLocation extends \Magento\Framework\Api\AbstractSimpleObject implements \MageSuite\StoreLocator\Api\Data\PickupLocationInterface
{
    public function getName(): ?string
    {
        return $this->getStringValue(self::NAME);
    }

    public function getContactName(): ?string
    {
        return $this->getStringValue(self::CONTACT_NAME);
    }

    public function getLatitude(): ?float
    {
        return $this->getFloatValue(self::LATITUDE);
    }

    public function getLongitude(): ?float
    {
        return $this->getFloatValue(self::LONGITUDE);
    }

    public function getSourceCode(): ?string
    {
        return $this->getStringValue(self::SOURCE_CODE);
    }

    public function getPickupLocationCode(): ?string
    {
        return $this->getStringValue(self::PICKUP_LOCATION_CODE);
    }

    public function getCity(): ?string
    {
        return $this->getStringValue(self::CITY);
    }

    public function getStreet(): ?string
    {
        return $this->getStringValue(self::STREET);
    }

    public function getRegion(): ?string
    {
        return $this->getStringValue(self::REGION);
    }

    public function getDescription(): ?string
    {
        return $this->getStringValue(self::DESCRIPTION);
    }

    public function getPostCode(): ?string
    {
        return $this->getStringValue(self::POST_CODE);
    }

    public function getCountryId(): ?string
    {
        return $this->getStringValue(self::COUNTRY_ID);
    }

    public function getEmail(): ?string
    {
        return $this->getStringValue(self::EMAIL);
    }

    public function getPhone(): ?string
    {
        return $this->getStringValue(self::PHONE);
    }

    public function getFax(): ?string
    {
        return $this->getStringValue(self::FAX);
    }

    public function getUrl(): ?string
    {
        return $this->getStringValue(self::URL);
    }

    protected function getStringValue(string $key): ?string
    {
        $value = $this->_get($key);

        return $value === null ? null : (string)$value;
    }

    protected function getFloatValue(string $key): ?float
    {
        $value = $this->_get($key);

        return $value === null ? null : (float)$value;
    }
}
