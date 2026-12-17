<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Model\Data;

class Place extends \Magento\Framework\Api\AbstractSimpleObject implements \MageSuite\StoreLocator\Api\Data\PlaceInterface
{
    public function getDescription(): ?string
    {
        $description = $this->_get(self::DESCRIPTION);

        return $description === null ? null : (string)$description;
    }
}
