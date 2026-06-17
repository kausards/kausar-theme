<?php

declare(strict_types=1);

namespace MotoGear\Helpers;

/**
 * Class Formatting
 *
 * Provides utility methods for formatting currencies and text.
 */
final class Formatting
{
    /**
     * Convert English numbers to Bengali numerals.
     *
     * @param string|int|float $number
     * @return string
     */
    public static function translateToBengaliNumber($number): string
    {
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bengali = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

        return str_replace($english, $bengali, (string) $number);
    }

    /**
     * Format BDT currency.
     *
     * @param float $amount
     * @param bool  $translate_numbers
     * @return string
     */
    public static function formatBdt(float $amount, bool $translate_numbers = false): string
    {
        $formatted = '৳' . number_format($amount, 0, '.', ',');

        if ($translate_numbers) {
            return self::translateToBengaliNumber($formatted);
        }

        return $formatted;
    }
}
