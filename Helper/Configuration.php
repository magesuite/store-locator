<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Helper;

class Configuration
{
    public const IS_ENABLED_CONFIG_PATH = 'store_locator/page/is_enabled';
    public const META_TITLE_CONFIG_PATH = 'store_locator/page/meta_title';
    public const META_DESCRIPTION_CONFIG_PATH = 'store_locator/page/meta_description';
    public const STORE_LOCATIONS_SOURCE_PATH = 'store_locator/configuration/stock_id';
    public const STORE_LOCATIONS_AVAILABILITY_MODE_PATH = 'store_locator/configuration/availability_mode';
    public const COUNTRY_ID_CONFIG_PATH = 'store_locator/configuration/country_id';

    public function __construct(
        protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {}

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::IS_ENABLED_CONFIG_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getMetaTitle(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(self::META_TITLE_CONFIG_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getMetaDescription(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(self::META_DESCRIPTION_CONFIG_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getStoreLocationsSource(?int $storeId = null): ?int
    {
        $stockId = $this->scopeConfig->getValue(self::STORE_LOCATIONS_SOURCE_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);

        return empty($stockId) ? null : (int)$stockId;
    }

    public function getAvailabilityMode(?int $storeId = null): ?string
    {
        return (string) $this->scopeConfig->getValue(self::STORE_LOCATIONS_AVAILABILITY_MODE_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getCountryIds(?int $storeId = null): array
    {
        $countryIds = (string)$this->scopeConfig->getValue(self::COUNTRY_ID_CONFIG_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, $storeId);

        if ($countryIds === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $countryIds))));
    }
}
