<?php

namespace Concrete\Package\LgtToolkit\Block\LgtButton;

defined('C5_EXECUTE') or die('Access Denied.');

use Page;
use LgtToolkit\Block\SafeUrl;
use LgtToolkit\Block\LinkType;
use Concrete\Core\Page\Stack\Stack;
use Concrete\Core\Block\BlockController;

class Controller extends BlockController
{
    protected $btTable = 'btLgtButton';
    protected $btDefaultSet = 'basic';
    protected $btInterfaceWidth = 400;
    protected $btInterfaceHeight = 550;
    protected bool $is_external;
    protected string $external_url;
    protected int $page_cID;
    protected int $fID;
    protected string $link_type;
    protected string $anchor;
    protected bool $full_width;
    protected string $style;
    protected string $button_size;

    public function getBlockTypeName()
    {
        return t('Button');
    }

    public function getBlockTypeDescription()
    {
        return t('Adds a button to a page.');
    }

    public function getStyles(): array
    {
        return [
            'primary' => 'Primary',
            'secondary' => 'Secondary',
            'success' => 'Success',
            'danger' => 'Danger',
            'warning' => 'Warning',
            'info' => 'Info',
            'light' => 'Light',
            'dark' => 'Dark',
            'link' => 'Link',
            'outline-primary' => 'Outline Primary',
            'outline-secondary' => 'Outline Secondary',
            'outline-success' => 'Outline Success',
            'outline-danger' => 'Outline Danger',
            'outline-warning' => 'Outline Warning',
            'outline-info' => 'Outline Info',
            'outline-light' => 'Outline Light',
            'outline-dark' => 'Outline Dark',
        ];
    }

    public function getAnchors()
    {
        $anchors = [];
        $c = Page::getCurrentPage();

        foreach ($c->getBlocks() as $block) {
            $blocks = [$block];

            if ($block->getBlockTypeHandle() == 'core_stack_display') {
                $stack = Stack::getByID($block->getInstance()->getStackID());
                $blocks = $stack ? $stack->getBlocks() : [];
            }

            foreach ($blocks as $b) {
                if ($b->getBlockTypeHandle() == 'lgt_anchor_target') {
                    $target = '#' . $b->getInstance()->target;
                    $anchors[$target] = $target;
                }
            }
        }

        return $anchors;
    }

    public function getLinkTypes()
    {
        $types = LinkType::options();

        if (count($this->getAnchors()) > 0) {
            $types['anchor'] = 'Page Anchor';
        }

        return $types;
    }

    public function save($args)
    {
        $args['full_width'] = (isset($args['full_width']) && $args['full_width'] != '') ? $args['full_width'] : 0;
        $args['link_type'] ??= empty($args['is_external']) ? LinkType::INTERNAL : LinkType::EXTERNAL;
        $isUrl = LinkType::isUrl($args['link_type']);
        // Not used by this block's view, kept for site templates that read them.
        $args['new_window'] = $isUrl ? 1 : 0;
        $args['is_external'] = $isUrl ? 1 : 0;

        if ($isUrl) {
            $args['external_url'] = LinkType::normaliseUrl($args['external_url']);
        }

        parent::save($args);
    }

    public function view()
    {
        // Blocks saved before link types existed only have is_external.
        $linkType = $this->link_type ?: ($this->is_external ? LinkType::EXTERNAL : LinkType::INTERNAL);

        $link = $linkType === 'anchor'
            ? SafeUrl::filter($this->anchor)
            : LinkType::url($linkType, $this->page_cID, $this->fID, $this->external_url);

        $this->set('link', $link ?: '#');
        $this->set('target', LinkType::target($linkType));

        // Generate Style
        $styles = ['btn'];

        if ($this->full_width) {
            $styles[] = 'btn-block';
        }

        if ($this->style) {
            $styles[] = 'btn-' . $this->style;
        }

        if ($this->button_size) {
            $styles[] = $this->button_size;
        }

        if ($this->link_type == 'anchor') {
            $styles[] = 'anchor-button';
        }

        $this->set('button_style', $styles);
    }
}
