<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Test\Integration\Model;

class AddressAutocompleteManagementTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\Framework\ObjectManagerInterface $objectManager;

    protected function setUp(): void
    {
        $this->objectManager = \Magento\TestFramework\ObjectManager::getInstance();
    }

    public function testItReturnsDescriptionOfEveryPrediction(): void
    {
        $addressAutocompleteManagement = $this->createAddressAutocompleteManagement($this->buildApiResponse([
            'status' => 'OK',
            'predictions' => [
                ['description' => 'Berlin, Germany'],
                ['description' => 'Berlin, MD, USA']
            ]
        ]));

        $places = $addressAutocompleteManagement->getList('Berlin');

        $this->assertEquals(
            ['Berlin, Germany', 'Berlin, MD, USA'],
            array_map(
                fn (\MageSuite\StoreLocator\Api\Data\PlaceInterface $place) => $place->getDescription(),
                $places
            )
        );
    }

    public function testItReturnsNoPlacesWhenApiFindsNoPredictions(): void
    {
        $addressAutocompleteManagement = $this->createAddressAutocompleteManagement($this->buildApiResponse([
            'status' => 'ZERO_RESULTS',
            'predictions' => []
        ]));

        $this->assertSame([], $addressAutocompleteManagement->getList('nonexistent place'));
    }

    public function testItThrowsExceptionWhenGoogleApiRequestFails(): void
    {
        $addressAutocompleteManagement = $this->createAddressAutocompleteManagement(null);

        $this->expectException(\Magento\Framework\Exception\LocalizedException::class);
        $this->expectExceptionMessage('PlaceAutocomplete request failed');

        $addressAutocompleteManagement->getList('Berlin');
    }

    public function testItHidesGoogleApiErrorMessageFromClientAndLogsItWithoutSearchedAddress(): void
    {
        $googleErrorMessage = 'This IP, site or mobile application is not authorized to use this API key. Request received from IP address 203.0.113.10, with empty referer';
        $logger = $this->createMock(\Psr\Log\LoggerInterface::class);
        $logger
            ->expects($this->once())
            ->method('error')
            ->with($this->callback(fn (string $message): bool => str_contains($message, $googleErrorMessage) && !str_contains($message, 'Unter den Linden')));

        $management = $this->createAddressAutocompleteManagement($this->buildApiResponse(['status' => 'REQUEST_DENIED', 'error_message' => $googleErrorMessage]), $logger);

        $this->expectException(\Magento\Framework\Exception\LocalizedException::class);
        $this->expectExceptionMessageMatches('/^PlaceAutocomplete request failed$/');

        $management->getList('Unter den Linden 1, Berlin');
    }

    public function testItNarrowsSuggestionsToRequestedCountry(): void
    {
        $placeAutocompleteResolver = $this->createMock(\MageSuite\GoogleApi\Service\PlaceAutocompleteResolver::class);
        $placeAutocompleteResolver
            ->expects($this->once())
            ->method('execute')
            ->with(['input' => 'Kra', 'components' => 'country:PL'])
            ->willReturn($this->buildApiResponse(['status' => 'ZERO_RESULTS', 'predictions' => []]));

        $addressAutocompleteManagement = $this->objectManager->create(
            \MageSuite\StoreLocator\Model\AddressAutocompleteManagement::class,
            ['placeAutocompleteResolver' => $placeAutocompleteResolver]
        );

        $addressAutocompleteManagement->getList('Kra', 'PL');
    }

    protected function createAddressAutocompleteManagement(?\stdClass $apiResponse, ?\Psr\Log\LoggerInterface $logger = null): \MageSuite\StoreLocator\Model\AddressAutocompleteManagement
    {
        $placeAutocompleteResolver = $this->createMock(\MageSuite\GoogleApi\Service\PlaceAutocompleteResolver::class);
        $placeAutocompleteResolver->method('execute')->willReturn($apiResponse);
        $googleApiResponseValidator = $this->objectManager->create(\MageSuite\StoreLocator\Service\GoogleApiResponseValidator::class, [
            'logger' => $logger ?? $this->createMock(\Psr\Log\LoggerInterface::class)
        ]);

        return $this->objectManager->create(\MageSuite\StoreLocator\Model\AddressAutocompleteManagement::class, [
            'placeAutocompleteResolver' => $placeAutocompleteResolver,
            'googleApiResponseValidator' => $googleApiResponseValidator
        ]);
    }

    protected function buildApiResponse(array $response): \stdClass
    {
        return json_decode(json_encode($response));
    }
}
