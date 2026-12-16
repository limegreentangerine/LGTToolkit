<?php

namespace LgtToolkit\Tests\Unit;

use File;
use Page;
use LgtToolkit\Block\LinkType;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class LinkTypeTest extends TestCase
{
    public static function links(): array
    {
        $url = 'https://example.org/v';

        // Every case also has the other types' values, which must be ignored.
        return [
            'internal' => ['internal', 3, 5, $url, 'https://example.com/about', '_self'],
            'missing page' => ['internal', 4, 5, $url, '', '_self'],
            'no page' => ['internal', 0, 5, $url, '', '_self'],
            'file' => ['file', 3, 5, $url, 'https://example.com/download_file/5', '_self'],
            'broken file' => ['file', 3, 6, $url, '', '_self'],
            'missing file' => ['file', 3, 7, $url, '', '_self'],
            'external' => ['external', 3, 5, $url, $url, '_blank'],
            'youtube' => ['youtube', 3, 5, $url, $url, '_blank'],
            'vimeo' => ['vimeo', 3, 5, $url, $url, '_blank'],
            'unsafe url' => ['youtube', 3, 5, 'javascript:alert(1)', '', '_blank'],
            'null url' => ['external', 0, 0, null, '', '_blank'],
            'no type' => ['', 3, 5, $url, '', '_self'],
            'null type' => [null, 3, 5, $url, '', '_self'],
        ];
    }

    #[DataProvider('links')]
    public function testResolvesLinkAndTarget(?string $type, int $cID, int $fID, ?string $url, string $link, string $target): void
    {
        self::assertSame($link, LinkType::url($type, $cID, $fID, $url));
        self::assertSame($target, LinkType::target($type));
    }

    public function testNormalisesUrls(): void
    {
        foreach (['https://a.com', 'HTTP://a.com', 'mailto:a@a.com', 'tel:+44123', '/contact', '#top', '?page=2', '//a.com', ''] as $url) {
            self::assertSame($url, LinkType::normaliseUrl($url));
        }

        self::assertSame('', LinkType::normaliseUrl(null));
        self::assertSame('http://www.a.com', LinkType::normaliseUrl(' www.a.com '));
        self::assertSame('http://a.com?next=https://b.com', LinkType::normaliseUrl('a.com?next=https://b.com'));
    }
    protected function setUp(): void
    {
        Page::$byId = [3 => new Page(3, '/about'), 4 => new Page(4, '/broken', true)];
        File::$byId = [5 => new File(5), 6 => new File(6, true)];
    }

    protected function tearDown(): void
    {
        Page::reset();
        File::$byId = [];
    }
}
