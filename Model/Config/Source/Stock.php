<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Config\Source;

class Stock implements \Magento\Framework\Option\ArrayInterface
{
    public function __construct(
        protected \Magento\InventoryApi\Api\StockRepositoryInterface $stockRepository
    ) {
    }

    public function toOptionArray(): array
    {
        $options = [['value' => '', 'label' => __('Stock assigned to website')]];

        foreach ($this->stockRepository->getList()->getItems() as $stock) {
            $options[] = ['value' => $stock->getStockId(), 'label' => $stock->getName()];
        }

        return $options;
    }
}
