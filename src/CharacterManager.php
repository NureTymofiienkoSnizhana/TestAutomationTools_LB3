<?php
namespace App;

use InvalidArgumentException;

class CharacterManager
{
    /**
     * Розрахунок модифікатора за значенням характеристики.
     * 1-10: -5
     * 11-50: 0
     * 51-90: +10
     * 91-100: +25
     *
     * @param int $value
     * @return int
     * @throws InvalidArgumentException
     */
    public function calculateModifier(int $value): int
    {
        if ($value < 1 || $value > 100) {
            throw new InvalidArgumentException("Значення повинно бути від 1 до 100.");
        }

        if ($value >= 1 && $value <= 10) {
            return -5;
        } elseif ($value >= 11 && $value <= 50) {
            return 0;
        } elseif ($value >= 51 && $value <= 90) {
            return 10;
        } elseif ($value >= 91 && $value <= 100) {
            return 25;
        }

        throw new InvalidArgumentException("Невідомий діапазон значень.");
    }

    /**
     * Розрахунок рівня.
     * 1 рівень за кожні повні 1000 XP.
     *
     * @param int $xp
     * @return int
     * @throws InvalidArgumentException
     */
    public function calculateLevel(int $xp): int
    {
        if ($xp < 0) {
            throw new InvalidArgumentException("XP не може бути від'ємним.");
        }

        return (int) floor($xp / 1000);
    }
}
