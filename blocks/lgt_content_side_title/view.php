<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<section id="<?php echo $bID; ?>" class="block__lgt-content-side-title" <?php echo $background; ?>>
    <div class="container">
        <div class="row <?php echo isset($gutter_size) ? h($gutter_size) : ''; ?> <?php echo isset($content_spacing) ? h($content_spacing) : ''; ?> <?php echo isset($content_arrangement) ? h($content_arrangement) : ''; ?> <?php echo isset($content_alignment) ? h($content_alignment) : ''; ?>">
            <div class="col-12 col-lg-<?php echo isset($size_title) ? (int) $size_title : 12; ?>">
                <h3><?php echo isset($title) ? h($title) : ''; ?></h3>
            </div>

            <div class="col-12 col-lg-<?php echo isset($size_content) ? (int) $size_content : 12; ?>">
                <?php echo isset($content) ? $content : ''; ?>

                <?php if (!empty($link)) { ?>
                    <a href="<?php echo h($link); ?>" class="btn btn-primary" target="<?php echo h($target ?? '_self'); ?>"><?php echo isset($buttonText) ? h($buttonText) : t('Learn more'); ?></a>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
