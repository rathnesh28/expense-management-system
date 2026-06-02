<?php

class Core_Config
{
    private static $items = array();

    public static function setItems($items)
    {
        self::$items = $items;
    }

    public static function get($key, $default = null)
    {
        $segments = explode('.', $key);
        $value = self::$items;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}
