<?php

namespace Concrete\Package\LgtToolkit\Block\LgtContentSideTitle;

defined('C5_EXECUTE') or die('Access Denied.');

use Page;
use LgtToolkit\Block\LinkType;
use Concrete\Core\Block\BlockController;
use Concrete\Core\Editor\LinkAbstractor;

class Controller extends BlockController
{
    protected $btTable = 'btLgtContentSideTitle';
    protected $btDefaultSet = 'basic';
    protected $btInterfaceWidth = 800;
    protected $btInterfaceHeight = 600;
    protected int $link_cID;
    // Nullable because blocks saved before these columns existed hold NULL.
    protected ?string $link_type = null;
    protected ?string $external_url = null;
    protected ?int $fID = null;
    protected string $content;
    protected string $hex_background;
    protected string $gutter_size;

    /**
     * Blocks saved before link types existed only have a page.
     */
    protected function getLinkType(): string
    {
        return $this->link_type ?? ($this->link_cID > 0 ? LinkType::INTERNAL : '');
    }

    public function getBlockTypeName()
    {
        return t('Content w/ Side Title');
    }

    public function getBlockTypeDescription()
    {
        return t('HTML/WYSIWYG Editor Content. With Side Title.');
    }

    public function getColumnSpacingOptions(): array
    {
        return [
            'justify-content-start' => t('Left'),
            'justify-content-end' => t('Right'),
            'justify-content-center' => t('Center'),
            'justify-content-around' => t('Space Around'),
            'justify-content-between' => t('Space Between'),
        ];
    }

    public function getColumnArrangementOptions(): array
    {
        return [
            'flex-row' => t('Title > Content'),
            'flex-row-reverse' => t('Content > Title'),
        ];
    }

    public function getColumnAlignmentOptions(): array
    {
        return [
            'align-items-center' => t('Centre'),
            'align-items-start' => t('Top'),
            'align-items-end' => t('Bottom'),
            'align-items-stretch' => t('Full Height'),
        ];
    }

    public function getColumnGutterSizeOptions(): array
    {
        $gutterSizes = [
            '' => t('Default'),
        ];

        for ($i = 0; $i <= 5; $i++) {
            $gutterSizes[$i] = $i;
        }

        return $gutterSizes;
    }

    public function getPage()
    {
        $page = Page::getByID($this->link_cID);

        if ($page !== null && !$page->isError()) {
            return $page;
        }

        return false;
    }

    public function add()
    {
        $this->set('color', $this->app->make('helper/form/color'));
    }

    public function edit()
    {
        $this->set('color', $this->app->make('helper/form/color'));
        $this->set('link_type', $this->getLinkType());
        $this->set('content', LinkAbstractor::translateFromEditMode($this->content));
    }

    public function view()
    {
        // Create background colour
        if (strlen($this->hex_background) > 0) {
            $background = ' style="background-color: #' . h(ltrim($this->hex_background, '#')) . '"';
        } else {
            $background = '';
        }

        if (strlen($this->gutter_size)) {
            $gutter_size = 'g-' . $this->gutter_size;
        } else {
            $gutter_size = '';
        }

        $this->set('gutter_size', $gutter_size);
        $this->set('background', $background);
        $linkType = $this->getLinkType();
        $this->set('link', LinkType::url($linkType, $this->link_cID, (int) $this->fID, $this->external_url));
        $this->set('target', LinkType::target($linkType));
        // Not used by this block's view, kept for site templates that link to $page.
        $this->set('page', $linkType === LinkType::INTERNAL ? $this->getPage() : false);
        $this->set('content', LinkAbstractor::translateFrom($this->content));
    }

    public function save($args)
    {
        $args['link_cID'] = $args['link_cID'] != '' ? $args['link_cID'] : 0;

        if (isset($args['link_type']) && $args['link_type'] !== LinkType::INTERNAL) {
            $args['link_cID'] = 0;
        }

        $args['fID'] = (int) ($args['fID'] ?? 0);
        $args['external_url'] = LinkType::normaliseUrl($args['external_url'] ?? '');
        $args['content'] = LinkAbstractor::translateTo($args['content']);

        parent::save($args);
    }
}
