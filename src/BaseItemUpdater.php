<?php

declare(strict_types=1);

namespace GildedRose;

abstract class BaseItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    final public function update(Item $item): void
    {
        $this->updateQualityForTheDay($item);
        $item->sellIn--;

        if ($this->isExpired($item)) {
            $this->updateQualityOnceExpired($item);
        }
    }

    abstract protected function updateQualityForTheDay(Item $item): void;

    abstract protected function updateQualityOnceExpired(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    protected function decreaseQuality(Item $item, int $amount): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
        }
    }

    protected function resetQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
