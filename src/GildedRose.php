<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private readonly ItemUpdaterFactory $updaterFactory;

    private readonly array $items;

    public function __construct(?array $items)
    {
        if ($items === null) {
            throw new \InvalidArgumentException('Inventory must not be null.');
        }

        $this->items = $items;
        $this->updaterFactory = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            if (! $item instanceof Item) {
                throw new \InvalidArgumentException('Inventory must only contain items.');
            }

            $this->updaterFactory->updaterFor($item)->update($item);
        }
    }
}
