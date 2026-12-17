<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model;

class AddressAutocompleteManagement implements \MageSuite\StoreLocator\Api\AddressAutocompleteManagementInterface
{
    public function __construct(
        protected \MageSuite\GoogleApi\Service\PlaceAutocompleteResolver $placeAutocompleteResolver,
        protected \MageSuite\StoreLocator\Service\CountryResolver $countryResolver,
        protected \MageSuite\StoreLocator\Api\Data\PlaceInterfaceFactory $placeFactory,
        protected \MageSuite\StoreLocator\Service\GoogleApiResponseValidator $googleApiResponseValidator
    ) {
    }

    public function getList(string $query, ?string $country = null): array
    {
        $params = ['input' => $query];
        $countryComponents = $this->countryResolver->resolveCountry($country);

        if (!empty($countryComponents)) {
            $params['components'] = $countryComponents;
        }

        $result = $this->googleApiResponseValidator->validate($this->placeAutocompleteResolver->execute($params), __('PlaceAutocomplete request failed'));

        $places = [];

        foreach ($result->predictions ?? [] as $prediction) {
            $places[] = $this->placeFactory->create([
                'data' => [\MageSuite\StoreLocator\Api\Data\PlaceInterface::DESCRIPTION => $prediction->description]
            ]);
        }

        return $places;
    }
}
