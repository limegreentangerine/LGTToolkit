<?php

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * Link type select with the matching page, URL and file fields. Include it inside a fieldset.
 * Extra fields in the same fieldset are toggled too if they have a data-link-types attribute.
 *
 * @var array<string, string> $linkTypes
 * @var string|null           $linkType
 * @var string                $pageField
 * @var int|null              $cID
 * @var string|null           $externalUrl
 * @var int|null              $fID
 */
$form = app('helper/form');
?>

<div class="form-group">
    <?php
    echo $form->label('link_type', t('Link Type'));
echo (string) $form->select('link_type', $linkTypes, $linkType);
?>
</div>

<div data-link-types="internal" class="form-group" style="display: none;">
    <?php
    echo $form->label($pageField, t('Choose Page'));
echo app('helper/form/page_selector')->selectPage($pageField, $cID);
?>
</div>

<div data-link-types="external youtube vimeo" class="form-group" style="display: none;">
    <?php
    echo $form->label('external_url', t('URL'));
echo $form->text('external_url', $externalUrl);
?>
</div>

<div data-link-types="file" class="form-group" style="display: none;">
    <?php
    echo $form->label('fID', t('File'));
echo app('helper/concrete/asset_library')->file('fID', 'fID', t('Choose File'), $fID);
?>
</div>

<script>
$(function() {
    $('select[name=link_type]').on('change', function() {
        var type = $(this).val();

        $(this).closest('fieldset').find('[data-link-types]').each(function() {
            $(this).toggle($(this).attr('data-link-types').split(' ').indexOf(type) !== -1);
        });
    }).trigger('change');
});
</script>
