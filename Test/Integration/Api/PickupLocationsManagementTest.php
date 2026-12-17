<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Test\Integration\Api;

#[\Magento\TestFramework\Fixture\DbIsolation(false)]
#[\Magento\TestFramework\Fixture\AppIsolation(true)]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Stock::class, [
    \Magento\InventoryApi\Api\Data\StockInterface::STOCK_ID => 31,
    \Magento\InventoryApi\Api\Data\StockInterface::NAME => 'Store locator REST stock'
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'sl-berlin',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'Berlin store',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => true,
    \Magento\InventoryApi\Api\Data\SourceInterface::CONTACT_NAME => 'Berlin contact',
    \Magento\InventoryApi\Api\Data\SourceInterface::DESCRIPTION => 'Berlin store description',
    \Magento\InventoryApi\Api\Data\SourceInterface::LATITUDE => 52.5312,
    \Magento\InventoryApi\Api\Data\SourceInterface::LONGITUDE => 13.3847,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'Berlin',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'Invalidenstrasse 117',
    \Magento\InventoryApi\Api\Data\SourceInterface::REGION => 'Berlin region',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => '10115',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'DE',
    \Magento\InventoryApi\Api\Data\SourceInterface::EMAIL => 'berlin@example.com',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '+49 30 123456789',
    \Magento\InventoryApi\Api\Data\SourceInterface::FAX => '+49 30 987654321',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 1,
        'frontend_description' => 'Berlin store description',
        'url' => 'example.com/berlin'
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\Source::class, [
    \Magento\InventoryApi\Api\Data\SourceInterface::SOURCE_CODE => 'sl-without-coordinates',
    \Magento\InventoryApi\Api\Data\SourceInterface::NAME => 'Store without coordinates',
    \Magento\InventoryApi\Api\Data\SourceInterface::ENABLED => true,
    \Magento\InventoryApi\Api\Data\SourceInterface::CITY => 'Hamburg',
    \Magento\InventoryApi\Api\Data\SourceInterface::STREET => 'Reeperbahn 1',
    \Magento\InventoryApi\Api\Data\SourceInterface::POSTCODE => '20359',
    \Magento\InventoryApi\Api\Data\SourceInterface::COUNTRY_ID => 'DE',
    \Magento\InventoryApi\Api\Data\SourceInterface::PHONE => '+49 40 123456789',
    \Magento\InventoryApi\Api\Data\SourceInterface::EXTENSION_ATTRIBUTES_KEY => [
        \Magento\InventoryInStorePickupApi\Api\Data\PickupLocationInterface::IS_PICKUP_LOCATION_ACTIVE => 1
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventoryApi\Test\Fixture\StockSourceLinks::class, [
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 31,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'sl-berlin'
    ],
    [
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::STOCK_ID => 31,
        \Magento\InventoryApi\Api\Data\StockSourceLinkInterface::SOURCE_CODE => 'sl-without-coordinates'
    ]
])]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\Store\Test\Fixture\Website::class, ['code' => 'sl_website'], 'website')]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\Store\Test\Fixture\Group::class, ['website_id' => '$website.id$'], 'group')]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\Store\Test\Fixture\Store::class, ['store_group_id' => '$group.id$', 'code' => 'sl_store'], 'store')]
#[\Magento\TestFramework\Fixture\DataFixture(\Magento\InventorySalesApi\Test\Fixture\StockSalesChannels::class, [
    'stock_id' => 31,
    'sales_channels' => ['sl_website']
])]
class PickupLocationsManagementTest extends \PHPUnit\Framework\TestCase
{
    protected const STOCK_ID = 31;

    protected ?\Magento\Framework\ObjectManagerInterface $objectManager;

    protected ?\MageSuite\StoreLocator\Api\PickupLocationsManagementInterface $pickupLocationsManagement;

    protected ?\Magento\InventoryApi\Api\SourceRepositoryInterface $sourceRepository;

    protected ?\Magento\Inventory\Model\Source\Command\GetSourcesAssignedToStockOrderedByPriorityCache $sourcesCache;

    protected ?\Magento\Store\Model\StoreManagerInterface $storeManager;

    protected function setUp(): void
    {
        $this->objectManager = \Magento\TestFramework\ObjectManager::getInstance();
        $this->pickupLocationsManagement = $this->objectManager->get(\MageSuite\StoreLocator\Api\PickupLocationsManagementInterface::class);
        $this->sourceRepository = $this->objectManager->get(\Magento\InventoryApi\Api\SourceRepositoryInterface::class);
        $this->sourcesCache = $this->objectManager->get(\Magento\Inventory\Model\Source\Command\GetSourcesAssignedToStockOrderedByPriorityCache::class);
        $this->storeManager = $this->objectManager->get(\Magento\Store\Model\StoreManagerInterface::class);
        $this->sourcesCache->_resetState();
        $this->objectManager->get(\MageSuite\StoreLocator\Model\Cache\Type\PickupLocations::class)->clean();
    }

    #[\Magento\TestFramework\Fixture\AppArea(\Magento\Framework\App\Area::AREA_WEBAPI_REST)]
    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_SOURCE_PATH,
        self::STOCK_ID,
        'store',
        'default'
    )]
    public function testItExposesPickupLocationsInGraphQlCompatibleRestPayload(): void
    {
        $serviceOutputProcessor = $this->objectManager->create(\Magento\Framework\Webapi\ServiceOutputProcessor::class, [
            'dataObjectProcessor' => $this->objectManager->create(\Magento\Framework\Reflection\DataObjectProcessor::class)
        ]);

        $payload = $serviceOutputProcessor->process(
            $this->pickupLocationsManagement->getList(),
            \MageSuite\StoreLocator\Api\PickupLocationsManagementInterface::class,
            'getList'
        );

        $this->assertEquals(
            [
                [
                    'name' => 'Berlin store',
                    'contactName' => 'Berlin contact',
                    'latitude' => 52.5312,
                    'longitude' => 13.3847,
                    'sourceCode' => 'sl-berlin',
                    'pickupLocationCode' => 'sl-berlin',
                    'city' => 'Berlin',
                    'street' => 'Invalidenstrasse 117',
                    'region' => 'Berlin region',
                    'description' => 'Berlin store description',
                    'postCode' => '10115',
                    'countryId' => 'DE',
                    'email' => 'berlin@example.com',
                    'phone' => '+49 30 123456789',
                    'fax' => '+49 30 987654321',
                    'url' => 'example.com/berlin'
                ]
            ],
            $payload,
            'Pickup locations in the REST payload must use the same field names as items of the storePickupLocations GraphQL query.'
        );
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_SOURCE_PATH,
        self::STOCK_ID,
        'store',
        'default'
    )]
    public function testItSkipsPickupLocationsWithoutCoordinates(): void
    {
        $sourceCodes = $this->getReturnedSourceCodes();

        $this->assertNotContains(
            'sl-without-coordinates',
            $sourceCodes,
            'A pickup location without latitude or longitude can not be placed on a map and must be skipped.'
        );
        $this->assertContains('sl-berlin', $sourceCodes);
    }

    public function testItResolvesStockAssignedToWebsiteWhenStockIsNotConfigured(): void
    {
        $this->storeManager->setCurrentStore('sl_store');

        $this->assertEquals(
            ['sl-berlin'],
            $this->getReturnedSourceCodes(),
            'With no stock configured, pickup locations must come from the stock assigned to the current website.'
        );
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::STORE_LOCATIONS_SOURCE_PATH,
        self::STOCK_ID,
        'store',
        'default'
    )]
    #[\Magento\TestFramework\Fixture\Cache(\MageSuite\StoreLocator\Model\Cache\Type\PickupLocations::TYPE_IDENTIFIER, true)]
    public function testItReturnsUpdatedPickupLocationsAfterSourceIsChanged(): void
    {
        $pickupLocations = $this->pickupLocationsManagement->getList();
        $this->assertEquals('Berlin store', $pickupLocations[0]->getName());

        $source = $this->sourceRepository->get('sl-berlin');
        $source->getExtensionAttributes()->setFrontendName('Berlin store renamed');
        $this->sourceRepository->save($source);

        $this->sourcesCache->_resetState();

        $updatedPickupLocations = $this->pickupLocationsManagement->getList();

        $this->assertEquals(
            'Berlin store renamed',
            $updatedPickupLocations[0]->getName(),
            'Pickup locations must reflect source changes instead of serving stale cached data.'
        );
    }

    protected function getReturnedSourceCodes(): array
    {
        return array_map(
            fn (\MageSuite\StoreLocator\Api\Data\PickupLocationInterface $pickupLocation) => $pickupLocation->getSourceCode(),
            $this->pickupLocationsManagement->getList()
        );
    }
}
