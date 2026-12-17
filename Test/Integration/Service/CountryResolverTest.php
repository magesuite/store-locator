<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Test\Integration\Service;

class CountryResolverTest extends \PHPUnit\Framework\TestCase
{
    protected ?\MageSuite\StoreLocator\Service\CountryResolver $countryResolver;

    protected function setUp(): void
    {
        $this->countryResolver = \Magento\TestFramework\ObjectManager::getInstance()
            ->get(\MageSuite\StoreLocator\Service\CountryResolver::class);
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::COUNTRY_ID_CONFIG_PATH,
        'DE,AT,CH',
        'store',
        'default'
    )]
    public function testItBuildsComponentsFromEveryConfiguredCountry(): void
    {
        $this->assertEquals(
            'country:DE|country:AT|country:CH',
            $this->countryResolver->resolveCountry(),
            'Every configured country must be sent to Google Maps API as an alternative component.'
        );
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::COUNTRY_ID_CONFIG_PATH,
        'DE,AT,CH',
        'store',
        'default'
    )]
    public function testItPrefersRequestedCountryOverConfiguredOnes(): void
    {
        $this->assertEquals(
            'country:PL',
            $this->countryResolver->resolveCountry('PL'),
            'An explicitly requested country must replace the configured ones.'
        );
    }

    #[\Magento\TestFramework\Fixture\Config(
        \MageSuite\StoreLocator\Helper\Configuration::COUNTRY_ID_CONFIG_PATH,
        '',
        'store',
        'default'
    )]
    public function testItBuildsNoComponentsWhenNoCountryIsConfigured(): void
    {
        $this->assertSame(
            '',
            $this->countryResolver->resolveCountry(),
            'With no country configured the search must not be narrowed at all.'
        );
    }
}
