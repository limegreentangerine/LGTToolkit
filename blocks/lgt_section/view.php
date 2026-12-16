<section class="lgt-section" style="<?php echo (isset($colors)) ? h($colors) : ''; ?>">
    <div class="container">
        <div class="row <?php echo (isset($gutter)) ? h($gutter) : ''; ?> <?php echo (isset($columnArrangement)) ? h($columnArrangement) : ''; ?> <?php echo (isset($horizontalAlignment)) ? h($horizontalAlignment) : ''; ?> <?php echo (isset($verticalAlignment)) ? h($verticalAlignment) : ''; ?>">
            <div class="col-12 col-lg-<?php echo (isset($imageColumnSize)) ? (int) $imageColumnSize : 12; ?>">
                <?php if (isset($mediaFile) && $mediaFile) {
                    $approvedVersion = $mediaFile->getApprovedVersion();
                    $mime = $approvedVersion->getMimeType();
                    ?>
                    <div class="lgt-section__media--container">
                        <?php
                                if (str_contains($mime, 'image')) {
                                    \View::element('picture', [
                                        'f' => $mediaFile,
                                        'classes' => [
                                            'lgt-section__media',
                                        ],
                                        'altText' => $mediaFile->getTitle(),
                                    ]);
                                } else {
                                    ?>
                            <video class="lgt-section__media" playsinline autoplay loop muted preload>
                                <source src="<?php echo h($mediaFile->getRelativePath()); ?>" type="<?php echo h($mime); ?>" />
                            </video>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <div class="col-12 col-lg-<?php echo (isset($contentColumnSize)) ? (int) $contentColumnSize : 12; ?>">
                <?php if (isset($title) && strlen($title) > 0) { ?>
                    <<?php echo (isset($headingClass)) ? $headingClass : 'h3'; ?> class="lgt-section__title"><?php echo h($title); ?></<?php echo (isset($headingClass)) ? $headingClass : 'h3'; ?>>
                <?php } ?>

                <?php if (isset($content) && strlen($content) > 0) { ?>
                    <div class="lgt-section__content <?php echo (isset($contentSize)) ? h($contentSize) : ''; ?>"><?php echo $content; ?></div>
                <?php } ?>

                <?php if (isset($linkUrl) && strlen($linkUrl) > 0) { ?>
                    <div class="lgt-section__link">
                        <a href="<?php echo h($linkUrl); ?>" class="<?php echo (isset($buttonSize)) ? h($buttonSize) : ''; ?> <?php echo (isset($buttonStyle)) ? h($buttonStyle) : 'btn btn-primary'; ?>" target="<?php echo h($target); ?>">
                            <?php echo (isset($linkText)) ? h($linkText) : t('Learn more'); ?>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
