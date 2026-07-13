<?php

namespace App\Helper;

class ResponseFormatter
{
    public static function send(array $items, string $format, string $rootTag): void
    {
        if (strtolower($format) === 'xml') {
            header('Content-Type: application/xml; charset=utf-8');
            echo self::toXml($items, $rootTag);
            return;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([$rootTag => $items], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    private static function toXml(array $items, string $rootTag): string
    {
        $xml = new \SimpleXMLElement("<{$rootTag}/>");
        self::arrayToXml($items, $xml);
        return (string) $xml->asXML();
    }

    private static function arrayToXml(array $data, \SimpleXMLElement $xml): void
    {
        foreach ($data as $key => $value) {
            $tag = is_int($key) ? 'item' : $key;

            if (is_array($value)) {
                $child = $xml->addChild($tag);
                self::arrayToXml($value, $child);
            } else {
                $xml->addChild($tag, htmlspecialchars((string) $value));
            }
        }
    }
}
