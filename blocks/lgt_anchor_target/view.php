<?php defined('C5_EXECUTE') or die('Access Denied.') ?>

<?php if (isset($c) && is_object($c) && $c->isEditMode()) { ?>
    <div id="<?php echo h($target); ?>" class="ccm-edit-mode-disabled-item"><?php echo t('Anchor Target: #%s.', h($target)); ?></div>
<?php } else { ?>
    <div id="<?php echo h($target); ?>" class="d-block"></div>
<?php } ?>
