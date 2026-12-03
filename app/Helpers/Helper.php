<?php

if (!function_exists('recuresive_array_merge')) {

    /**
     * Merge array
     *
     * @param array $array1
     * @param array $array2
     * 
     * @return array merged array
     */
    function recuresive_array_merge(array $array1, array $array2): array
    {
        $merged = $array1;
        foreach ($array2 as $key => $value) {
            if (is_array($value) && isset($merged[$key]) && is_array($merged[$key])) {
                $merged[$key] = recuresive_array_merge($merged[$key], $value);
            } else if (is_numeric($key)) {
                if (!in_array($value, $merged)) {
                    $merged[] = $value;
                }
            } else {
                $merged[$key] = $value;
            }
        }

        return $merged;
    }
}