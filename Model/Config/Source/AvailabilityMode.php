<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Config\Source;

class AvailabilityMode implements \Magento\Framework\Option\ArrayInterface
{
    public const STORES_AVAILABILITY_MODE_SHOW_ALL = 'show_all';

    public const STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY = 'show_enabled_only';

    public function toOptionArray(): array
    {
        return [
            [
                'value' => self::STORES_AVAILABILITY_MODE_SHOW_ALL,
                'label' => __('Show all stores'),
                'image' => 'MageSuite_StoreLocator::images/show_all.png',
                'description' => __('In this mode, all stores will be shown on map, regardless of their status as in store pickup dropdown.')
            ],
            [
                'value' => self::STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY,
                'label' => __('Show enabled only'),
                'image' => 'MageSuite_StoreLocator::images/show_enabled.png',
                'description' => __('In this mode, only stores available to pickup will be shown on map.')
            ]
        ];
    }
}
