<?php

namespace LgtToolkit\Block;

use File;
use Page;

final class LinkType
{
    public const INTERNAL = 'internal';
    public const EXTERNAL = 'external';
    public const FILE = 'file';
    public const YOUTUBE = 'youtube';
    public const VIMEO = 'vimeo';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::INTERNAL => t('Internal'),
            self::EXTERNAL => t('External'),
            self::FILE => t('File Download'),
            self::YOUTUBE => t('Youtube Video'),
            self::VIMEO => t('Vimeo Video'),
        ];
    }

    /**
     * Whether the type stores a typed-in URL rather than a page or file.
     */
    public static function isUrl(?string $type): bool
    {
        return in_array($type, [self::EXTERNAL, self::YOUTUBE, self::VIMEO], true);
    }

    public static function target(?string $type): string
    {
        return self::isUrl($type) ? '_blank' : '_self';
    }

    /**
     * Return the link for the type, or an empty string if its page, file or URL is missing or unsafe.
     */
    public static function url(?string $type, int $cID, int $fID, ?string $url): string
    {
        if (self::isUrl($type)) {
            return SafeUrl::filter($url);
        }

        if ($type === self::INTERNAL && $cID > 0) {
            $page = Page::getByID($cID);

            return is_object($page) && !$page->isError() ? (string) $page->getCollectionLink() : '';
        }

        if ($type === self::FILE && $fID > 0) {
            $file = File::getByID($fID);

            return is_object($file) && !$file->isError() ? (string) $file->getDownloadURL() : '';
        }

        return '';
    }

    /**
     * Add http:// to a typed-in URL that has no scheme. Root-relative, anchor and query links are left alone.
     */
    public static function normaliseUrl(?string $url): string
    {
        $url = trim((string) $url);

        if ($url === '' || preg_match('~^(https?://|mailto:|tel:|[/#?])~i', $url)) {
            return $url;
        }

        return 'http://' . $url;
    }
}
