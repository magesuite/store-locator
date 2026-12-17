<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Service;

class CountryResolver
{
    public function __construct(
        protected \MageSuite\StoreLocator\Helper\Configuration $configuration
    ) {
    }

    public function resolveCountry(?string $country = null): string
    {
        return $this->buildCountryComponents($this->resolveCountryIds($country));
    }

    public function resolveCountryIds(?string $country = null): array
    {
        if (!empty($country)) {
            return [$country];
        }

        return $this->configuration->getCountryIds();
    }

    public function buildCountryComponents(array $countryIds): string
    {
        return implode('|', array_map([$this, 'buildCountryComponent'], $countryIds));
    }

    protected function buildCountryComponent(string $countryId): string
    {
        return sprintf('country:%s', $countryId);
    }
}
