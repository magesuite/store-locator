<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Cache;

class PickupLocationsCache
{
    public function __construct(
        protected \MageSuite\StoreLocator\Model\Cache\Type\PickupLocations $cache,
        protected \Magento\Framework\Serialize\SerializerInterface $serializer
    ) {
    }

    public function load(string $identifier): ?array
    {
        $cachedData = $this->cache->load($identifier);

        if ($cachedData === false) {
            return null;
        }

        return $this->serializer->unserialize($cachedData);
    }

    public function save(array $data, string $identifier): void
    {
        $this->cache->save($this->serializer->serialize($data), $identifier, [\MageSuite\StoreLocator\Model\Cache\Type\PickupLocations::CACHE_TAG]);
    }

    public function flush(): void
    {
        $this->cache->clean();
    }
}
