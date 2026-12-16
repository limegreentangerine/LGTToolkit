<?php if (isset($page)) { ?>
    <article class="border-bottom border-2">
        <h5><?php echo h($page->getCollectionName()); ?></h5>

        <?php if (strlen($page->getCollectionDescription()) > 0) { ?>
            <p><?php echo h($page->getCollectionDescription()); ?></p>
        <?php } ?>

        <a href="<?php echo h($page->getCollectionLink()); ?>" class="btn btn-link">
            <?php echo (isset($adapter)) ? $adapter->translate('Read more') : 'Read more'; ?>
        </a>
    </article>
<?php } ?>
