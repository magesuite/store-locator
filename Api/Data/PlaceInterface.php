<?php

declare(strict_types=1);

namespace MageSuite\StoreLocator\Api\Data;

interface PlaceInterface
{
    public const DESCRIPTION = 'description';

    /**
     * @return string|null
     */
    public function getDescription(): ?string;
}
