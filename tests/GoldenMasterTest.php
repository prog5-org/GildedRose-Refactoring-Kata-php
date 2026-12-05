<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

final class GoldenMasterTest extends TestCase
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
    ];

    private const DAYS = 3;

    private const REFERENCE = __DIR__ . '/fixtures/golden-master.txt';

    public function testBehaviorMatchesTheGoldenMaster(): void
    {
        $actual = $this->simulate();

        if (getenv('GOLDEN_UPDATE') !== false) {
            file_put_contents(self::REFERENCE, $actual);
        }

        $expected = file_get_contents(self::REFERENCE);
        self::assertNotFalse($expected);
        self::assertSame($expected, $actual);
    }

    private function simulate(): string
    {
        $output = '';

        foreach (self::NAMES as $name) {
            for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $output .= $this->simulateOne($name, $sellIn, $quality);
                }
            }
        }

        for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
            $output .= $this->simulateOne('Sulfuras, Hand of Ragnaros', $sellIn, 80);
        }

        return $output;
    }

    private function simulateOne(string $name, int $sellIn, int $quality): string
    {
        $item = new Item($name, $sellIn, $quality);
        $app = new GildedRose([$item]);
        $line = (string) $item;

        for ($day = 1; $day <= self::DAYS; $day++) {
            $app->updateQuality();
            $line .= " -> {$item->sellIn},{$item->quality}";
        }

        return $line . PHP_EOL;
    }
}
