<?php

namespace App\Infrastructure\Config;

final class ConfigLoader
{
    /**
     * @return array
     */
    public function loadFromPhp($filePath)
    {
        if (!is_file($filePath)) {
            throw new \RuntimeException('Config fájl nem található: ' . $filePath);
        }
        $data = require $filePath;
        if (!is_array($data)) {
            throw new \RuntimeException('A PHP config fájl nem tömböt adott vissza.');
        }
        return $data;
    }

    /**
     * @return array
     */
    public function loadFromJson($filePath)
    {
        if (!is_file($filePath)) {
            throw new \RuntimeException('Config fájl nem található: ' . $filePath);
        }
        $json = file_get_contents($filePath);
        $data = json_decode($json, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Érvénytelen JSON config.');
        }
        return $data;
    }
}
