<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<?php if (isset($c) && is_object($c) && $c->isEditMode()) { ?>
	<div class="ccm-edit-mode-disabled-item"><?php echo t('Vimeo Video'); ?></div>
<?php } elseif (isset($vimeoVid)) { ?>
	<section id="<?php echo $bID; ?>" class="block__lgt-vimeo-video">
		<div class="block__lgt-vimeo-video--wrapper">
			<div class="block__lgt-vimeo-video--responsive <?php echo $this->controller->portrait() ? 'portrait' : ''; ?>">
				<iframe src="//player.vimeo.com/video/<?php echo (int) $vimeoVid; ?>?autoplay=<?php echo $this->controller->autoplay(); ?>&loop=<?php echo $this->controller->loop(); ?>&title=<?php echo $this->controller->showIntroTitle(); ?>&byline=<?php echo $this->controller->showByline(); ?>&portrait=<?php echo $this->controller->portrait(); ?><?php echo (isset($vimeoColor)) ? '&color=' . h($vimeoColor) : ''; ?>"
					width="<?php echo (int) ($vvWidth ?? 500); ?>"
					height="<?php echo (int) ($vvHeight ?? 200); ?>"
					frameborder="0"
					webkitallowfullscreen
					mozallowfullscreen
					allowfullscreen>
				</iframe>
			</div>

			<?php if ($this->controller->showLink()) { ?>
				<p class="block__lgt-vimeo-video--link">
					<?php echo t('<a href="http://vimeo.com/%s" target="blank">%s</a> from <a href="http://vimeo.com/%s" target="_blank">%s</a> on <a href="https://vimeo.com" target="_blank">Vimeo</a>.', (int) $vimeoVid, h($vvTitle ?? ''), h($vvUser ?? ''), h($vvUser ?? '')); ?>
				</p>
			<?php } ?>
		</div>
	</section>
<?php } ?>
