<?php

namespace LgtToolkit\Tests\Unit;

use LgtToolkit\Block\SafeUrl;
use LgtToolkit\ManualLink\Link;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class BlockOutputSafetyTest extends TestCase
{
    public static function safeUrls(): array
    {
        return array_map(static fn($url) => [$url], [
            '', 'https://example.com/a?b=c:d', 'HTTP://example.com', 'mailto:a@example.com', 'tel:+441234567890',
            '/get-involved', '#top', 'www.example.com', '/search?a=1&b=2#top', '/search?a=1&amp;b=2',
        ]);
    }

    public static function unsafeUrls(): array
    {
        return array_map(static fn($url) => [$url], [
            'javascript:alert(1)', ' JavaScript:alert(1)', "java\tscript:alert(1)", 'javascript&#58;alert(1)',
            'javascript&colon;alert(1)', '&#1;javascript:alert(1)', 'java&#13;script:alert(1)',
            '&#x0D;javascript:alert(1)', 'data:text/html,x', 'vbscript:x',
        ]);
    }

    #[DataProvider('safeUrls')]
    public function testKeepsSafeUrls(string $url): void
    {
        self::assertSame($url, SafeUrl::filter($url));
    }

    #[DataProvider('unsafeUrls')]
    public function testDropsUnsafeUrls(string $url): void
    {
        self::assertSame('', SafeUrl::filter($url));
    }

    public function testDefaultViewEscapesEditorValues(): void
    {
        $attack = '"><script>alert(1)</script>';
        $colors = $gutter = $columnArrangement = $horizontalAlignment = $verticalAlignment = $attack;
        $title = $contentSize = $buttonSize = $buttonStyle = $linkText = $target = $linkUrl = $attack;
        $content = '<p>Rich text</p>';

        ob_start();
        include __DIR__ . '/../../blocks/lgt_section/view.php';
        $html = ob_get_clean();

        self::assertStringNotContainsString('<script>', $html);
        self::assertStringContainsString('<p>Rich text</p>', $html);
    }

    public static function views(): array
    {
        return array_map(static fn($file) => [$file], [
            'blocks/lgt_ajax_file_list/view.php',
            'blocks/lgt_ajax_page_list/view.php',
            'blocks/lgt_anchor_menu/view.php',
            'blocks/lgt_anchor_target/view.php',
            'blocks/lgt_blockquote/view.php',
            'blocks/lgt_button/view.php',
            'blocks/lgt_content_side_title/view.php',
            'blocks/lgt_fileset_gallery/view.php',
            'blocks/lgt_manual_nav/view.php',
            'blocks/lgt_video/view.php',
            'blocks/lgt_video/templates/grid.php',
            'blocks/lgt_vimeo_video/view.php',
            'elements/lgt_ajax_file_list/gallery.php',
            'elements/lgt_ajax_page_list/card.php',
            'elements/lgt_ajax_page_list/list.php',
            'elements/lgt_ajax_page_list/media-list.php',
        ]);
    }

    #[DataProvider('views')]
    public function testViewsEscapeEditorValues(string $file): void
    {
        $attack = '"><script>alert(1)</script>';
        // Answers every getter with the attack string, and nested objects with itself.
        $hostile = new class($attack) {
            public function __construct(private string $attack) {}

            public function __call(string $name, array $args): mixed
            {
                return match ($name) {
                    'isEditMode' => false,
                    'getCollectionID' => 1,
                    'autoplay', 'loop', 'showIntroTitle', 'showByline', 'portrait', 'showLink' => true,
                    'getAttribute', 'getPageController' => $this,
                    default => $this->attack,
                };
            }
        };

        $render = function (string $file) use ($attack, $hostile): string {
            $bID = 1;
            $c = $page = $file_ = $video = $poster = $hostile;
            $title = $buttonText = $button_text = $ajaxTemplateHandle = $target = $quote = $author = $link = $attack;
            $gutter_size = $content_spacing = $content_arrangement = $content_alignment = $colour = $attack;
            $size_title = $size_content = $vimeoVid = $vvTitle = $vvUser = $vimeoColor = $vvWidth = $vvHeight = $attack;
            $background = str_contains($file, 'blockquote') ? $attack : ''; // side title builds its own attribute
            $content = '<p>Rich text</p>';
            $muted = $controls = true;
            $parent_cID = 1;
            $button_style = [$attack];
            $navigation = [['target' => $attack, 'name' => $attack]];
            $tree = [$attack => $attack];
            $files = [['path' => $attack, 'title' => $attack]];
            $links = [$hostile];
            $path = __DIR__ . '/../../' . $file;
            $file = $file_;

            ob_start();
            include $path;

            return ob_get_clean();
        };

        $html = $render->call(new class($hostile) {
            public function __construct(public object $controller) {}
        }, $file);

        self::assertStringContainsString('alert(1)', $html);
        self::assertStringNotContainsString('<script>', $html);
    }

    public function testManualNavDropsScriptLinks(): void
    {
        $link = (new Link())->setIsExternal(1);

        self::assertSame('', $link->setExternalURL('javascript:alert(1)//http://')->getPath());
        self::assertSame('https://example.com', $link->setExternalURL('https://example.com')->getPath());
    }

    public function testManualNavResolvesLinkTypes(): void
    {
        \File::$byId = [5 => new \File(5)];
        $link = (new Link())->setIsExternal(0)->setFileID(5)->setExternalURL('https://vimeo.com/1');

        $link->setLinkType('file');
        self::assertSame('https://example.com/download_file/5', $link->getPath());
        self::assertSame('_self', $link->getTarget());

        $link->setLinkType('vimeo');
        self::assertSame('https://vimeo.com/1', $link->getPath());
        self::assertSame('_blank', $link->getTarget());

        \File::$byId = [];
    }

    public function testManualNavLinksWithoutATypeUseIsExternal(): void
    {
        $link = (new Link())->setLinkType(null)->setExternalURL('https://example.com');

        self::assertSame('https://example.com', $link->setIsExternal(1)->getPath());
        self::assertSame('_blank', $link->getTarget());
        self::assertSame('internal', $link->setIsExternal(0)->getLinkType());
        self::assertSame('_self', $link->getTarget());
    }
}
