<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\ViewModel;

class RestEndpoints implements \Magento\Framework\View\Element\Block\ArgumentInterface
{
    protected const PICKUP_LOCATIONS_RESOURCE = 'store-locator/pickup-locations';

    protected const ADDRESS_LOCATION_RESOURCE = 'store-locator/address-location';

    protected const ADDRESS_AUTOCOMPLETE_RESOURCE = 'store-locator/address-autocomplete';

    public function __construct(
        protected \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
    }

    public function getPickupLocationsUrl(): string
    {
        return $this->buildEndpointUrl(self::PICKUP_LOCATIONS_RESOURCE);
    }

    public function getAddressLocationUrl(): string
    {
        return $this->buildEndpointUrl(self::ADDRESS_LOCATION_RESOURCE);
    }

    public function getAddressAutocompleteUrl(): string
    {
        return $this->buildEndpointUrl(self::ADDRESS_AUTOCOMPLETE_RESOURCE);
    }

    protected function buildEndpointUrl(string $resource): string
    {
        $store = $this->storeManager->getStore();

        return sprintf(
            '%srest/%s/V1/%s',
            $store->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB),
            $store->getCode(),
            $resource
        );
    }
}
