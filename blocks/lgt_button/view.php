<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<section id="<?php echo $bID; ?>" class="block__lgt-button">
    <div class="container">
        <a href="<?php echo h($link ?? ''); ?>" class="<?php echo isset($button_style) ? h(implode(' ', $button_style)) : ''; ?>" target="<?php echo h($target ?? '_self'); ?>"><?php echo h($button_text ?? t('Click here')); ?></a>
    </div>
</section>
