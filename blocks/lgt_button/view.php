<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<section id="<?php echo $bID; ?>" class="block__lgt-button">
    <div class="container">
        <a href="<?php echo h($link ?? ''); ?>" class="<?php echo isset($button_style) ? h(implode(' ', $button_style)) : ''; ?>" <?php echo isset($new_window) ? 'target="_blank"' : ''; ?>><?php echo h($button_text ?? t('Click here')); ?></a>
    </div>
</section>
