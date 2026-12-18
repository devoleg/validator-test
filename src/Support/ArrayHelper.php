<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Provides helper methods for working with arrays
 */
class ArrayHelper
{
    /**
     * Convert an array to a human-readable list
     * 
     * @param list<string> $array List for converting
     * @param string|null $text Optional text with placeholders:
     *      {list} - Formatted list
     *      {plural} - Plural suffix
     * @return string
     */
    public static function toHumanReadableList(array $array, ?string $text = null): string
    {
        $result = '';
        foreach (array_reverse($array) as $i => $item) {
            $delimiter = match ($i) {
                0 => ' ',
                1 => ' and ',
                default => ', '
            };
            $result = $item . $delimiter . $result;
        }
        $result = trim($result);
        
        if ($text !== null) {
            $replace = [
                '{list}'   => $result,
                '{plural}' => count($array) > 1 ? 's' : ''
            ];
            $result = str_replace(array_keys($replace), array_values($replace), $text);
        }
        
        return $result;
    }
}