<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private ItemUpdater $defaultUpdater;

    private array $updatersByName;

    public function __construct()
    {
        $this->defaultUpdater = new NormalItemUpdater();
        $this->updatersByName = [
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::SULFURAS => new SulfurasUpdater(),
            self::BACKSTAGE_PASSES => new BackstagePassUpdater(),
        ];
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        $updater = $this->updatersByName[$item->name] ?? null;

        if ($updater instanceof ItemUpdater) {
            return $updater;
        }

        return $this->defaultUpdater;
    }
}
