<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\PickupLocation\Mapper\PreProcessor;

class FrontendName implements \Magento\InventoryInStorePickupApi\Model\Mapper\PreProcessorInterface
{
    public function process(\Magento\InventoryApi\Api\Data\SourceInterface $source, mixed $value): string
    {
        if (empty($value)) {
            $value = $source->getName();
        }

        return $value;
    }
}
