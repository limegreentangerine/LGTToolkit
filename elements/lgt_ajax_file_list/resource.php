<?php if (isset($file)) { ?>
    <div class="d-flex align-items-center">
        <?php if (in_array($file->getApprovedVersion()->getExtension(), $supported ?? [])) { ?>
            <div class="flex-shrink-0">
                <img class="img-fluid" src="<?php echo h($file->getRelativePath()); ?>" alt="<?php echo h($file->getTitle()); ?>" />
            </div>
        <?php } ?>

        <div class="flex-grow-1 ms-3">
            <h5><?php echo h($file->getTitle()); ?></h5>
            <p class="m-0"><small><?php echo t('Last updated: %s', $file->getDateAdded()->format('d/m/Y')); ?></small></p>
            <p class="m-0"><small><?php echo h($file->getSize()); ?></small></p>

            <a href="<?php echo h($file->getDownloadURL()); ?>" class="btn btn-link px-0">
                <?php echo isset($adapter) ? $adapter->translate('Download') : 'Download'; ?>
            </a>
        </div>
    </div>
<?php } ?>
