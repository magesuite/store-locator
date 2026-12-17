<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model;

class AddressLocationManagement implements \MageSuite\StoreLocator\Api\AddressLocationManagementInterface
{
    protected const LOCATION_TYPE_COUNTRY = 'country';

    public function __construct(
        protected \MageSuite\GoogleApi\Service\GeoLocationResolver $geoLocationResolver,
        protected \MageSuite\StoreLocator\Service\CountryResolver $countryResolver,
        protected \MageSuite\StoreLocator\Api\Data\GeoLocationInterfaceFactory $geoLocationFactory,
        protected \MageSuite\StoreLocator\Service\GoogleApiResponseValidator $googleApiResponseValidator
    ) {
    }

    public function get(string $query, ?string $country = null): \MageSuite\StoreLocator\Api\Data\GeoLocationInterface
    {
        $countryIds = $this->countryResolver->resolveCountryIds($country);
        $result = $this->googleApiResponseValidator->validate($this->geoLocationResolver->execute($this->buildParams($query, $countryIds)), __('GeoLocation request failed'));

        return $this->geoLocationFactory->create(['data' => $this->extractCoordinates($result, $countryIds)]);
    }

    protected function buildParams(string $query, array $countryIds): array
    {
        if (count($countryIds) !== 1) {
            return ['address' => $query];
        }

        return ['address' => $query, 'components' => $this->countryResolver->buildCountryComponents($countryIds)];
    }

    protected function extractCoordinates(\stdClass $result, array $countryIds): array
    {
        foreach ($result->results ?? [] as $location) {
            if (!$this->isLocationAccepted($location, $countryIds)) {
                continue;
            }

            return [
                \MageSuite\StoreLocator\Api\Data\GeoLocationInterface::LATITUDE => $location->geometry->location->lat,
                \MageSuite\StoreLocator\Api\Data\GeoLocationInterface::LONGITUDE => $location->geometry->location->lng
            ];
        }

        return [];
    }

    protected function isLocationAccepted(\stdClass $location, array $countryIds): bool
    {
        if (in_array(self::LOCATION_TYPE_COUNTRY, $location->types)) {
            return false;
        }

        if (count($countryIds) <= 1) {
            return true;
        }

        return in_array($this->getLocationCountryId($location), $countryIds, true);
    }

    protected function getLocationCountryId(\stdClass $location): ?string
    {
        foreach ($location->address_components ?? [] as $addressComponent) {
            if (in_array(self::LOCATION_TYPE_COUNTRY, $addressComponent->types ?? [])) {
                return $addressComponent->short_name;
            }
        }

        return null;
    }
}
