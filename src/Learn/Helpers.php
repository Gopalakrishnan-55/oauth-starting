<?php

namespace MyApp;

use ZealPHP\App;

class Helpers
{
    public static function getConfig(string $key, $default = false): string|bool
    {
        $path = parse_ini_file(App::$cwd . "/.env", true, INI_SCANNER_RAW);
        if ($path === false) die("Configuration details are currently unavailable.");
        if (isset($path[$key])) {
            return $path[$key];
        } else {
            return $default; 
        }
    }

    public static function uuid4(): string
    {
        $d = random_bytes(16);
        $d[6] = chr((ord($d[6]) & 0x0f) | 0x40);
        $d[8] = chr((ord($d[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($d), 4));
    }
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
 
}
