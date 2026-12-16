
<?php if (isset($file)) { ?>
    <article class="card">
        <img class="card-img-top" src="<?php echo h($file->getRelativePath()); ?>" alt="<?php echo h($file->getTitle()); ?>" />
    </article>
<?php } ?>
