<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model;

class GetPickupLocationsByStockId
{
    public function __construct(
        protected \Magento\InventoryApi\Api\GetSourcesAssignedToStockOrderedByPriorityInterface $getSourcesAssignedToStockOrderedByPriority,
        protected \Magento\InventoryInStorePickupApi\Model\Mapper $mapper,
        protected \Magento\InventoryInStorePickup\Model\Source\GetIsPickupLocationActive $getIsPickupLocationActive,
        protected \MageSuite\StoreLocator\Helper\Configuration $configuration,
        protected \Magento\Framework\Filter\RemoveAccents $removeAccents
    ) {
    }

    public function execute(int $stockId, string $query = ''): array
    {
        $query = $this->removeAccents->filter($query);
        $sources = $this->getSourcesAssignedToStockOrderedByPriority->execute($stockId);

        $pickupLocations = [];

        foreach ($sources as $source) {
            if (!$this->shouldSourceBeDisplayed($source)) {
                continue;
            }

            if (empty($query)) {
                $pickupLocations[] = $this->mapper->map($source);
                continue;
            }

            if ($this->sourceMatchQuery($source, $query)) {
                $pickupLocations[] = $this->mapper->map($source);
            }
        }

        return $pickupLocations;
    }

    protected function shouldSourceBeDisplayed(\Magento\InventoryApi\Api\Data\SourceInterface $source): bool
    {
        if (!$source->isEnabled()) {
            return false;
        }

        if ($this->configuration->getAvailabilityMode() === \MageSuite\StoreLocator\Model\Config\Source\AvailabilityMode::STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY) {
            return $this->getIsPickupLocationActive->execute($source);
        }

        return true;
    }

    protected function sourceMatchQuery(\Magento\InventoryApi\Api\Data\SourceInterface $source, string $query): bool
    {
        return $this->sourceMatchCity((string)$source->getCity(), $query) || $query === $source->getPostcode();
    }

    protected function sourceMatchCity(string $city, string $query): bool
    {
        return mb_stripos($this->removeAccents->filter($city), $query) === 0;
    }
}
