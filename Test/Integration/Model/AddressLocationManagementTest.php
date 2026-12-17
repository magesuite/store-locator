<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Test\Integration\Model;

class AddressLocationManagementTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\Framework\ObjectManagerInterface $objectManager;

    protected function setUp(): void
    {
        $this->objectManager = \Magento\TestFramework\ObjectManager::getInstance();
    }

    public function testItReturnsCoordinatesOfFirstResultWhichIsNotACountry(): void
    {
        $addressLocationManagement = $this->createAddressLocationManagement($this->buildApiResponse([
            'status' => 'OK',
            'results' => [
                [
                    'types' => ['country', 'political'],
                    'geometry' => ['location' => ['lat' => 51.1657, 'lng' => 10.4515]]
                ],
                [
                    'types' => ['locality', 'political'],
                    'geometry' => ['location' => ['lat' => 52.52, 'lng' => 13.405]]
                ]
            ]
        ]));

        $geoLocation = $addressLocationManagement->get('Berlin');

        $this->assertEquals(52.52, $geoLocation->getLatitude(), 'Country level results must be skipped in favour of a precise one.');
        $this->assertEquals(13.405, $geoLocation->getLongitude());
    }

    public function testItReturnsNoCoordinatesWhenOnlyCountryResultsAreReturned(): void
    {
        $addressLocationManagement = $this->createAddressLocationManagement($this->buildApiResponse([
            'status' => 'OK',
            'results' => [
                [
                    'types' => ['country', 'political'],
                    'geometry' => ['location' => ['lat' => 51.1657, 'lng' => 10.4515]]
                ]
            ]
        ]));

        $geoLocation = $addressLocationManagement->get('Germany');

        $this->assertNull($geoLocation->getLatitude(), 'A country level result must not be returned as a searched location.');
        $this->assertNull($geoLocation->getLongitude());
    }

    public function testItThrowsExceptionWhenGoogleApiRequestFails(): void
    {
        $addressLocationManagement = $this->createAddressLocationManagement(null);

        $this->expectException(\Magento\Framework\Exception\LocalizedException::class);
        $this->expectExceptionMessage('GeoLocation request failed');

        $addressLocationManagement->get('Berlin');
    }

    public function testItHidesGoogleApiErrorMessageFromClientAndLogsItWithoutSearchedAddress(): void
    {
        $googleErrorMessage = 'This IP, site or mobile application is not authorized to use this API key. Request received from IP address 203.0.113.10, with empty referer';
        $logger = $this->createMock(\Psr\Log\LoggerInterface::class);
        $logger
            ->expects($this->once())
            ->method('error')
            ->with($this->callback(fn (string $message): bool => str_contains($message, $googleErrorMessage) && !str_contains($message, 'Unter den Linden')));

        $management = $this->createAddressLocationManagement($this->buildApiResponse(['status' => 'REQUEST_DENIED', 'error_message' => $googleErrorMessage]), $logger);

        $this->expectException(\Magento\Framework\Exception\LocalizedException::class);
        $this->expectExceptionMessageMatches('/^GeoLocation request failed$/');

        $management->get('Unter den Linden 1, Berlin');
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::COUNTRY_ID_CONFIG_PATH,
        'DE',
        'store',
        'default'
    )]
    public function testItNarrowsGeocodingToSingleConfiguredCountry(): void
    {
        $geoLocationResolver = $this->createMock(\MageSuite\GoogleApi\Service\GeoLocationResolver::class);
        $geoLocationResolver
            ->expects($this->once())
            ->method('execute')
            ->with(['address' => 'Berlin', 'components' => 'country:DE'])
            ->willReturn($this->buildApiResponse(['status' => 'ZERO_RESULTS', 'results' => []]));

        $addressLocationManagement = $this->objectManager->create(
            \MageSuite\StoreLocator\Model\AddressLocationManagement::class,
            ['geoLocationResolver' => $geoLocationResolver]
        );

        $addressLocationManagement->get('Berlin');
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::COUNTRY_ID_CONFIG_PATH,
        'DE,AT',
        'store',
        'default'
    )]
    public function testItSkipsResultsOutsideConfiguredCountriesInsteadOfSendingRepeatedCountryFilters(): void
    {
        $geoLocationResolver = $this->createMock(\MageSuite\GoogleApi\Service\GeoLocationResolver::class);
        $geoLocationResolver
            ->expects($this->once())
            ->method('execute')
            ->with(['address' => 'Frankfurt'])
            ->willReturn($this->buildApiResponse([
                'status' => 'OK',
                'results' => [
                    [
                        'types' => ['locality', 'political'],
                        'address_components' => [['short_name' => 'US', 'types' => ['country', 'political']]],
                        'geometry' => ['location' => ['lat' => 38.2009, 'lng' => -84.8733]]
                    ],
                    [
                        'types' => ['locality', 'political'],
                        'address_components' => [['short_name' => 'DE', 'types' => ['country', 'political']]],
                        'geometry' => ['location' => ['lat' => 50.1109, 'lng' => 8.6821]]
                    ]
                ]
            ]));

        $addressLocationManagement = $this->objectManager->create(
            \MageSuite\StoreLocator\Model\AddressLocationManagement::class,
            ['geoLocationResolver' => $geoLocationResolver]
        );

        $geoLocation = $addressLocationManagement->get('Frankfurt');

        $this->assertEquals(50.1109, $geoLocation->getLatitude(), 'Google Geocoding rejects repeated country filters, so a result outside the configured countries must be skipped locally.');
        $this->assertEquals(8.6821, $geoLocation->getLongitude());
    }

    #[\Magento\TestFramework\Fixture\AppArea(\Magento\Framework\App\Area::AREA_WEBAPI_REST)]
    public function testItExposesMissingCoordinatesAsNullsInRestPayload(): void
    {
        $addressLocationManagement = $this->createAddressLocationManagement($this->buildApiResponse(['status' => 'ZERO_RESULTS', 'results' => []]));
        $serviceOutputProcessor = $this->objectManager->create(\Magento\Framework\Webapi\ServiceOutputProcessor::class, [
            'dataObjectProcessor' => $this->objectManager->create(\Magento\Framework\Reflection\DataObjectProcessor::class)
        ]);

        $payload = $serviceOutputProcessor->process(
            $addressLocationManagement->get('Nowhere'),
            \MageSuite\StoreLocator\Api\AddressLocationManagementInterface::class,
            'get'
        );

        $this->assertSame(
            ['latitude' => null, 'longitude' => null],
            $payload,
            'Like the addressLocation GraphQL query, the REST payload must keep both coordinates as nulls when nothing is found.'
        );
    }

    protected function createAddressLocationManagement(?\stdClass $apiResponse, ?\Psr\Log\LoggerInterface $logger = null): \MageSuite\StoreLocator\Model\AddressLocationManagement
    {
        $geoLocationResolver = $this->createMock(\MageSuite\GoogleApi\Service\GeoLocationResolver::class);
        $geoLocationResolver->method('execute')->willReturn($apiResponse);
        $googleApiResponseValidator = $this->objectManager->create(\MageSuite\StoreLocator\Service\GoogleApiResponseValidator::class, [
            'logger' => $logger ?? $this->createMock(\Psr\Log\LoggerInterface::class)
        ]);

        return $this->objectManager->create(\MageSuite\StoreLocator\Model\AddressLocationManagement::class, [
            'geoLocationResolver' => $geoLocationResolver,
            'googleApiResponseValidator' => $googleApiResponseValidator
        ]);
    }

    protected function buildApiResponse(array $response): \stdClass
    {
        return json_decode(json_encode($response));
    }
}
