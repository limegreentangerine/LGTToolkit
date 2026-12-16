<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<fieldset>
    <legend><?php echo t('Button Styles'); ?></legend>

    <div class="form-group">
        <?php echo $form->label('button_text', t('Button Text')); ?>
        <input name="button_text" class="form-control" placeholder="<?php echo h(t('Button Text')); ?>" value="<?php echo h($button_text ?? null); ?>" type="text" required="required" />
    </div>

    <div class="form-group override-button-colors">
        <label class="control-label"><?php echo t('Button Style'); ?></label>

        <table>
            <?php
            foreach ($this->controller->getStyles() as $k => $v) {
                echo '<tr>';
                echo '<td width="50%">';
                echo '<div class="radio">';
                echo '<label>';
                echo '<input type="radio" name="style" value="' . $k . '"' . (isset($style) && $style == $k ? ' checked="checked"' : '') . ' />';
                echo t($v);
                echo '</label>';
                echo '</div>';
                echo '</td><td vertical-align="center" align="center" class="td-' . $k . '">';
                echo '<button class="btn btn-' . $k . '" type="button">Example</button>';
                echo '</td>';
                echo '</tr>';
            }
?>
        </table>
    </div>

    <div class="form-group">
        <label class="form-label"><?php echo t('Size') ?></label>
        <select name="button_size"class="form-control">
            <option value="" <?php echo isset($button_size) && $button_size == '' ? 'selected="selected"' : ''?>><?php echo t('Normal'); ?></option>
            <option value="btn-sm" <?php echo isset($button_size) && $button_size == 'btn-sm' ? 'selected="selected"' : ''?>><?php echo t('Small'); ?></option>
            <option value="btn-lg" <?php echo isset($button_size) && $button_size == 'btn-lg' ? 'selected="selected"' : ''?>><?php echo t('Large'); ?></option>
        </select>
    </div>

    <div class="form-group">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="full_width" id="full_width" value="1" <?php echo (isset($full_width) && $full_width == 1) ? 'checked="checked"' : '' ?> />
            <label for="full_width" class="form-check-label"><?php echo t('Make button full width to containing element?'); ?></label>
        </div>
    </div>
</fieldset>

<fieldset>
    <legend><?php echo t('Link'); ?></legend>

    <?php
    View::element('link_type_fields', [
        'linkTypes' => $this->controller->getLinkTypes(),
        'linkType' => ($link_type ?? '') ?: (empty($is_external) ? 'internal' : 'external'),
        'pageField' => 'page_cID',
        'cID' => $page_cID ?? null,
        'externalUrl' => $external_url ?? null,
        'fID' => $fID ?? null,
    ], 'lgt_toolkit');
?>

    <?php if (count($this->controller->getAnchors()) > 0) { ?>
        <div data-link-types="anchor" class="form-group" style="display: none;">
            <?php echo $form->label('anchor', t('Anchor')); ?>
            <?php
            $anchors = array_merge(['' => 'Choose anchor...' ], $this->controller->getAnchors());
        echo (string) $form->select('anchor', $anchors, $anchor ?? null);
        ?>
        </div>
    <?php } ?>
</fieldset>
