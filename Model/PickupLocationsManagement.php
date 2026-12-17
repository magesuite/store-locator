<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model;

class PickupLocationsManagement implements \MageSuite\StoreLocator\Api\PickupLocationsManagementInterface
{
    protected const CACHE_IDENTIFIER_FORMAT = 'store_locator_pickup_locations_%d_%d';

    public function __construct(
        protected \Magento\Store\Model\StoreManagerInterface $storeManager,
        protected \Magento\InventorySalesApi\Api\StockResolverInterface $stockResolver,
        protected \MageSuite\StoreLocator\Model\GetPickupLocationsByStockId $getPickupLocationsByStockId,
        protected \MageSuite\StoreLocator\Helper\Configuration $configuration,
        protected \MageSuite\StoreLocator\Model\Cache\PickupLocationsCache $cache,
        protected \MageSuite\StoreLocator\Api\Data\PickupLocationInterfaceFactory $pickupLocationFactory,
        protected \Psr\Log\LoggerInterface $logger
    ) {
    }

    public function getList(): array
    {
        $stockId = $this->resolveStockId();
        $cacheIdentifier = $this->buildCacheIdentifier($stockId);

        $pickupLocationsData = $this->cache->load($cacheIdentifier);

        if ($pickupLocationsData === null) {
            $pickupLocationsData = $this->collectPickupLocationsData($stockId);
            $this->cache->save($pickupLocationsData, $cacheIdentifier);
        }

        return array_map(
            fn (array $pickupLocationData) => $this->pickupLocationFactory->create(['data' => $pickupLocationData]),
            $pickupLocationsData
        );
    }

    protected function resolveStockId(): int
    {
        $stockIdFromConfiguration = $this->configuration->getStoreLocationsSource();

        if ($stockIdFromConfiguration !== null) {
            return $stockIdFromConfiguration;
        }

        $websiteCode = $this->storeManager->getWebsite()->getCode();

        return (int)$this->stockResolver
            ->execute(\Magento\InventorySalesApi\Api\Data\SalesChannelInterface::TYPE_WEBSITE, $websiteCode)
            ->getStockId();
    }

    protected function collectPickupLocationsData(int $stockId): array
    {
        $pickupLocationsData = [];

        foreach ($this->getPickupLocationsByStockId->execute($stockId) as $pickupLocation) {
            if ($pickupLocation->getLatitude() === null || $pickupLocation->getLongitude() === null) {
                $this->logger->warning(sprintf(
                    'Pickup location "%s" skipped: missing latitude or longitude.',
                    $pickupLocation->getPickupLocationCode()
                ));

                continue;
            }

            $pickupLocationsData[] = $this->mapPickupLocation($pickupLocation);
        }

        return $pickupLocationsData;
    }

    protected function mapPickupLocation(\Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface $pickupLocation): array
    {
        return [
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::NAME => $pickupLocation->getName(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::CONTACT_NAME => $pickupLocation->getContactName(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::LATITUDE => $pickupLocation->getLatitude(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::LONGITUDE => $pickupLocation->getLongitude(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::SOURCE_CODE => $pickupLocation->getPickupLocationCode(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::PICKUP_LOCATION_CODE => $pickupLocation->getPickupLocationCode(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::CITY => $pickupLocation->getCity(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::STREET => $pickupLocation->getStreet(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::REGION => $pickupLocation->getRegion(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::DESCRIPTION => $pickupLocation->getDescription(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::POST_CODE => $pickupLocation->getPostcode(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::COUNTRY_ID => $pickupLocation->getCountryId(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::EMAIL => $pickupLocation->getEmail(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::PHONE => $pickupLocation->getPhone(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::FAX => $pickupLocation->getFax(),
            \MageSuite\StoreLocator\Api\Data\PickupLocationInterface::URL => $pickupLocation->getExtensionAttributes()?->getUrl()
        ];
    }

    protected function buildCacheIdentifier(int $stockId): string
    {
        return sprintf(
            self::CACHE_IDENTIFIER_FORMAT,
            (int)$this->storeManager->getStore()->getId(),
            $stockId
        );
    }
}
