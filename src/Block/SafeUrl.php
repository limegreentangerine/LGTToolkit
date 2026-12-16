<?php

namespace LgtToolkit\Block;

final class SafeUrl
{
    /**
     * Return the URL if it is relative or uses http(s), mailto or tel, otherwise an empty string (blocks javascript: links).
     */
    public static function filter(?string $url): string
    {
        // Browsers decode entities and ignore control characters and whitespace when reading the scheme.
        $normalised = preg_replace('/[\x00-\x20]+/', '', html_entity_decode((string) $url, ENT_QUOTES | ENT_HTML5));

        // PHP leaves entities like &#1; undecoded but browsers do not, so reject any that remain.
        if (preg_match('/&#x?[0-9a-f]+;/i', $normalised)) {
            return '';
        }

        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $normalised, $match)
            && !in_array(strtolower($match[1]), ['http', 'https', 'mailto', 'tel'], true)) {
            return '';
        }

        return (string) $url;
    }
}
