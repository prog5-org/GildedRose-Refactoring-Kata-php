<?php

declare(strict_types=1);

namespace GildedRose;

final class ConjuredItemUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }
}
