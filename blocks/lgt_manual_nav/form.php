<?php defined('C5_EXECUTE') or die('Access Denied.'); ?>

<?php if (isset($view)) { ?>
    <div class="ccm-lgt-manual-nav-block-container">
        <fieldset>
            <legend><?php echo t('Nav Title'); ?></legend>

            <div class="form-group">
                <?php
                    echo $form->label('nav_title', t('Nav Title'));
    echo $form->text('nav_title', $title ?? null);
    ?>
            </div>

        </fieldset>

        <fieldset>
            <legend><?php echo t('Manual Navigation'); ?></legend>

            <div class="ccm-lgt-manual-nav-entries ccm-lgt-manual-nav-entries-<?php echo $bID ?? 0; ?>"></div>
            <div>
                <button type="button" class="btn btn-success ccm-add-lgt-manual-nav-entry ccm-add-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>"><?php echo t('Add Link'); ?></button>
            </div>
        </fieldset>
    </div>

    <script>
        $(document).ready(function() {
            var lgtManualNavBlock = $('.ccm-lgt-manual-nav-entries-<?php echo $bID ?? 0; ?>');
            var _templateLink = _.template($('#lgt-manual-nav-<?php echo $bID ?? 0; ?>').html());

            var attachDelete = function($obj) {
                $obj.click(function() {
                    var deleteIt = confirm('<?php echo t('Are you sure?'); ?>');
                    if (deleteIt === true) {
                        var slideID = $(this).closest('.ccm-lgt-manual-nav-entry').find('.editor-content').attr('id');
                        $(this).closest('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>').remove();
                        doSortCount();
                    }
                });
            };

            var attachCopyTitle = function($obj) {
                $obj.on('focus blur', function() {
                    $(this).closest('.form-group').find('span').html($(this).val());
                });
            };

            var doSortCount = function() {
                $('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>').each(function(index) {
                    $(this).find('.ccm-lgt-manual-nav-entry-sort').val(index);
                });
            };

            lgtManualNavBlock.on('change', 'select[data-field=entry-link-select]', function() {
                var container = $(this).closest('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>');
                var type = $(this).val();

                container.find('[data-link-types]').each(function() {
                    $(this).toggleClass('link-type-show', $(this).attr('data-link-types').split(' ').indexOf(type) !== -1);
                });
            });

            <?php if (isset($rows)) { ?>

                <?php foreach ($rows as $row) { ?>
                    lgtManualNavBlock.append(_templateLink({
                        title: '<?php echo addslashes(h($row['title'])); ?>',
                        link_type: '<?php echo h($row['link_type'] ?: ($row['is_external'] ? 'external' : 'internal')); ?>',
                        fID: <?php echo (int) $row['fID']; ?>,
                        external_url: '<?php echo addslashes(h($row['external_url'])); ?>',
                        sort_order: '<?php echo $row['sort_order']; ?>'
                    }));

                    lgtManualNavBlock.find('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>:last-child div[data-field=entry-link-page-selector]').concretePageSelector({
                        'inputName': '<?php echo $view->field('page_cID'); ?>[]', 'cID': <?php echo (0 == $row['is_external']) ? intval($row['page_cID']) : 'false'; ?>
                    });
                <?php } ?>

            <?php } ?>

            lgtManualNavBlock.find('concrete-file-input').parent().concreteVue({ context: 'cms' });
            doSortCount();
            lgtManualNavBlock.find('select[data-field=entry-link-select]').trigger('change');

            $('.ccm-add-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>').click(function() {
                var thisModal = $(this).closest('.ui-dialog-content');
                lgtManualNavBlock.append(_templateLink({
                    title: '',
                    link_type: 'internal',
                    fID: 0,
                    page_cID: '',
                    external_url: '',
                    sort_order: ''
                }));

                $('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>').not('.link-closed').each(function() {
                    $(this).addClass('link-closed');
                    var thisEditButton = $(this).closest('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>').find('.btn.ccm-edit-link');
                    thisEditButton.text(thisEditButton.data('linkEditText'));
                });
                var newLink = $('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>').last();
                var closeText = newLink.find('.btn.ccm-edit-link').data('linkCloseText');
                newLink.removeClass('link-closed').find('.btn.ccm-edit-link').text(closeText);

                thisModal.scrollTop(newLink.offset().top);
                attachDelete(newLink.find('.ccm-delete-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>'));
                attachCopyTitle(newLink.find('.title-field-<?php echo $bID ?? 0; ?>'));
                newLink.find('div[data-field=entry-link-page-selector-select]').concretePageSelector({
                    'inputName': '<?php echo $view->field('page_cID'); ?>[]'
                });
                newLink.find('concrete-file-input').parent().concreteVue({ context: 'cms' });
                doSortCount();
            });

            $('.ccm-lgt-manual-nav-entries-<?php echo $bID ?? 0; ?>').on('click','.ccm-edit-link', function() {
                $(this).closest('.ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>').toggleClass('link-closed');
                var thisEditButton = $(this);
                if (thisEditButton.data('linkEditText') === thisEditButton.text()) {
                    thisEditButton.text(thisEditButton.data('linkCloseText'));
                } else if (thisEditButton.data('linkCloseText') === thisEditButton.text()) {
                    thisEditButton.text(thisEditButton.data('linkEditText'));
                }
            });

            $('.ccm-lgt-manual-nav-entries-<?php echo $bID ?? 0; ?>').sortable({
                placeholder: 'ui-state-highlight',
                axis: 'y',
                handle: 'i.fa-arrows',
                cursor: 'move',
                update: function() {
                    doSortCount();
                }
            });

            attachDelete($('.ccm-delete-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>'));
            attachCopyTitle($('.title-field-<?php echo $bID ?? 0; ?>'));
        });
    </script>

    <script type="text/template" id="lgt-manual-nav-<?php echo $bID ?? 0; ?>">
        <div class="ccm-lgt-manual-nav-entry ccm-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?> well link-closed">

            <div class="form-group" >
                <label class="control-label"><?php echo t('Title'); ?></label>
                <input class="form-control ccm-input-text title-field-<?php echo $bID ?? 0; ?>" type="text" name="<?php echo $view->field('title'); ?>[]" value="<%=title%>" />
                <span class=""><%=title%></span>
            </div>

            <div class="form-group" >
                <label class="control-label"><?php echo t('Link'); ?></label>
                <select data-field="entry-link-select" name="link_type[]" class="form-control" style="width: 60%">
                    <?php foreach (LgtToolkit\Block\LinkType::options() as $value => $name) { ?>
                        <option value="<?php echo h($value); ?>" <% if (link_type === '<?php echo h($value); ?>') { %>selected<% } %>><?php echo h($name); ?></option>
                    <?php } ?>
                </select>
            </div>

            <div data-field="entry-link-page-selector" data-link-types="internal" class="form-group link-type link-type-show">
                <label class="control-label"><?php echo t('Choose Page:'); ?></label>
                <div data-field="entry-link-page-selector-select"></div>
            </div>

            <div data-field="entry-link-url" data-link-types="external youtube vimeo" class="form-group link-type">
                <label class="control-label"><?php echo t('URL:'); ?></label>
                <input class="form-control ccm-input-text" type="text" name="<?php echo $view->field('external_url'); ?>[]" value="<%=external_url%>" />
            </div>

            <div data-link-types="file" class="form-group link-type">
                <label class="control-label"><?php echo t('File:'); ?></label>
                <div>
                    <concrete-file-input :file-id="<%=fID%>" choose-text="<?php echo h(t('Choose File')); ?>" input-name="<?php echo $view->field('fID'); ?>[]"></concrete-file-input>
                </div>
            </div>

            <button type="button" class="btn btn-sm btn-default ccm-edit-link ccm-edit-link-<?php echo $bID ?? 0; ?>" data-link-close-text="<?php echo t('Collapse'); ?>" data-link-edit-text="<?php echo t('Edit'); ?>"><?php echo t('Edit'); ?></button>
            <button type="button" class="btn btn-sm btn-danger ccm-delete-lgt-manual-nav-entry ccm-delete-lgt-manual-nav-entry-<?php echo $bID ?? 0; ?>"><?php echo t('Remove'); ?></button>
            <i class="fa fa-arrows"></i>

            <input class="ccm-lgt-manual-nav-entry-sort" type="hidden" name="<?php echo $view->field('sort_order'); ?>[]" value="<%=sort_order%>"/>
        </div>
    </script>
<?php } ?>
