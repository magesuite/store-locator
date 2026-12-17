<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Test\Integration\Model;

#[\Magento\TestFramework\Fixture\DbIsolation(false)]
#[\Magento\TestFramework\Fixture\AppIsolation(true)]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Stock::class, [
    \Magento\InventoryApi\Api\Data\StockInterface::STOCK_ID => 30,
    \Magento\InventoryApi\Api\Data\StockInterface::NAME => 'Store locator stock'
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'eu-1',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'EU-source-1',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => true,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'city-1',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => 'postcode-1',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'DE',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'street-1',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '111111111',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 1
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'eu-2',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'EU-source-2',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => true,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'city-2',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => 'postcode-2',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'DE',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'street-2',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '222222222',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 1
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'eu-3',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'EU-source-3',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => true,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'Königsbrück',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => 'postcode-3',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'DE',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'street-3',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '333333333',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 1
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'eu-pickup-disabled',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'EU-source-pickup-disabled',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => true,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'city-4',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => 'postcode-4',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'DE',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'street-4',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '444444444',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 0
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'us-1',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'US-source-1',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => true,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'city-5',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => 'postcode-5',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'US',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'street-5',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '555555555',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 0
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'eu-source-disabled',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'EU-source-disabled',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => false,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'city-6',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => 'postcode-6',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'DE',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'street-6',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '666666666',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 1
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\StockSourceLinks::class, [
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 30,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'eu-1'
    ],
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 30,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'eu-2'
    ],
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 30,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'eu-3'
    ],
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 30,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'eu-pickup-disabled'
    ],
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 30,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'us-1'
    ],
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 30,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'eu-source-disabled'
    ]
])]
class GetPickupLocationsByStockIdTest extends \PHPUnit\Framework\TestCase
{
    protected const STOCK_ID = 30;

    protected ?\MageSuite\StoreLocator\Model\GetPickupLocationsByStockId $getPickupLocationsByStockId;

    protected ?\Magento\Inventory\Model\Source\Command\GetSourcesAssignedToStockOrderedByPriorityCache $sourcesCache;

    protected function setUp(): void
    {
        $objectManager = \Magento\TestFramework\ObjectManager::getInstance();
        $this->getPickupLocationsByStockId = $objectManager->get(\MageSuite\StoreLocator\Model\GetPickupLocationsByStockId::class);
        $this->sourcesCache = $objectManager->get(\Magento\Inventory\Model\Source\Command\GetSourcesAssignedToStockOrderedByPriorityCache::class);
        $this->sourcesCache->_resetState();
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_AVAILABILITY_MODE_PATH,
        \MageSuite\StoreLocator\Model\Config\Source\AvailabilityMode::STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY,
        'store',
        'default'
    )]
    public function testItReturnsPickupEnabledSourcesOnly(): void
    {
        $pickupLocations = $this->getPickupLocationsByStockId->execute(self::STOCK_ID);

        $this->assertEquals(
            ['eu-1', 'eu-2', 'eu-3'],
            $this->getPickupLocationCodes($pickupLocations),
            'Only enabled sources marked as active pickup locations must be returned in show_enabled_only mode.'
        );
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_AVAILABILITY_MODE_PATH,
        \MageSuite\StoreLocator\Model\Config\Source\AvailabilityMode::STORES_AVAILABILITY_MODE_SHOW_ALL,
        'store',
        'default'
    )]
    public function testItReturnsAllSourcesInShowAllMode(): void
    {
        $pickupLocations = $this->getPickupLocationsByStockId->execute(self::STOCK_ID);

        $this->assertEquals(
            ['eu-1', 'eu-2', 'eu-3', 'eu-pickup-disabled', 'us-1'],
            $this->getPickupLocationCodes($pickupLocations),
            'All enabled sources assigned to the stock must be returned in show_all mode, regardless of their pickup location status.'
        );
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_AVAILABILITY_MODE_PATH,
        \MageSuite\StoreLocator\Model\Config\Source\AvailabilityMode::STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY,
        'store',
        'default'
    )]
    public function testItMatchesCityByPrefixOnly(): void
    {
        $this->assertEquals(['eu-1', 'eu-2'], $this->getMatchedCodes('ci'), 'A city prefix must match every city starting with it.');
        $this->assertEquals(['eu-2'], $this->getMatchedCodes('city-2'), 'A full city name must match a single source.');
        $this->assertEquals(['eu-1', 'eu-2'], $this->getMatchedCodes('CITY'), 'City matching must be case insensitive.');
        $this->assertEquals([], $this->getMatchedCodes('ty'), 'A fragment which is not a city prefix must not match.');
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_AVAILABILITY_MODE_PATH,
        \MageSuite\StoreLocator\Model\Config\Source\AvailabilityMode::STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY,
        'store',
        'default'
    )]
    public function testItMatchesPostcodeOnlyByExactValue(): void
    {
        $this->assertEquals(['eu-3'], $this->getMatchedCodes('postcode-3'), 'An exact postcode must match its source.');
        $this->assertEquals([], $this->getMatchedCodes('POSTCODE-3'), 'Postcode matching must be case sensitive.');
        $this->assertEquals([], $this->getMatchedCodes('postcode'), 'A postcode prefix must not match.');
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_AVAILABILITY_MODE_PATH,
        \MageSuite\StoreLocator\Model\Config\Source\AvailabilityMode::STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY,
        'store',
        'default'
    )]
    public function testItIgnoresAccentsWhenMatchingCity(): void
    {
        $this->assertEquals(['eu-3'], $this->getMatchedCodes('Königsbrück'), 'An accented query must match the accented city.');
        $this->assertEquals(['eu-3'], $this->getMatchedCodes('Konigsbruck'), 'A query without accents must match the accented city.');
        $this->assertEquals(['eu-3'], $this->getMatchedCodes('konig'), 'An accent insensitive prefix must match the accented city.');
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_AVAILABILITY_MODE_PATH,
        \MageSuite\StoreLocator\Model\Config\Source\AvailabilityMode::STORES_AVAILABILITY_MODE_SHOW_ENABLED_ONLY,
        'store',
        'default'
    )]
    public function testItTreatsWhitespaceQueryAsSearchedValue(): void
    {
        $this->assertEquals(['eu-1', 'eu-2', 'eu-3'], $this->getMatchedCodes(''), 'An empty query must return every displayable source.');
        $this->assertEquals([], $this->getMatchedCodes('  '), 'A whitespace only query must be searched for instead of being treated as empty.');
    }

    protected function getMatchedCodes(string $query): array
    {
        return $this->getPickupLocationCodes($this->getPickupLocationsByStockId->execute(self::STOCK_ID, $query));
    }

    protected function getPickupLocationCodes(array $pickupLocations): array
    {
        return array_map(
            fn (\Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface $pickupLocation) => $pickupLocation->getPickupLocationCode(),
            $pickupLocations
        );
    }
}
