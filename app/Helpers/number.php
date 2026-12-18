<?php

if (!function_exists('indian_format')) {
    /**
     * Format a number in South Asian numbering system (lakh/crore).
     * Example: 1234567 -> 12,34,567
     */
    function indian_format($num)
    {
        $num = (int) $num;
        if ($num < 0) return '-' . indian_format(-$num);
        if ($num < 1000) return (string) $num;

        $num = (string) $num;
        $len = strlen($num);

        // Last 3 digits stay together
        $last3 = substr($num, -3);
        $rest = substr($num, 0, $len - 3);

        // Remaining digits are grouped in pairs
        $groups = [];
        while (strlen($rest) > 0) {
            array_unshift($groups, substr($rest, -2));
            $rest = substr($rest, 0, strlen($rest) - 2);
        }

        return implode(',', $groups) . ',' . $last3;
    }
}

if (!function_exists('compact_number')) {
    function compact_number($num): string
    {
        $num = (float) $num;
        $absolute = abs($num);
        $units = [
            1000000000000 => 'T',
            1000000000 => 'B',
            1000000 => 'M',
            1000 => 'K',
        ];

        foreach ($units as $value => $suffix) {
            if ($absolute >= $value) {
                $formatted = number_format($num / $value, $absolute >= $value * 100 ? 0 : 2);
                return rtrim(rtrim($formatted, '0'), '.') . $suffix;
            }
        }

        return number_format($num, 0);
    }
}
