<?php Block::put('breadcrumb'); ?>
    <ul>
        <li><a href="<?= Backend::url('xitara/faq/faq') ?>"><?= e(
    trans('xitara.faq::lang.faqs.menu_label'),
) ?></a></li>
        <li><?= e(trans($this->pageTitle)) ?></li>
    </ul>
<?php Block::endPut(); ?>

<?php if (!$this->fatalError): ?>

    <?= Form::open(['class' => 'layout']) ?>

        <div class="layout-row">
            <?= $this->formRender() ?>
        </div>

        <div class="form-buttons">
            <div class="loading-indicator-container">
                <button
                    type="submit"
                    data-request="onSave"
                    data-request-data="redirect:0"
                    data-hotkey="ctrl+s, cmd+s"
                    data-load-indicator="<?= e(
                        trans('backend::lang.form.saving_name', ['name' => $formRecordName]),
                    ) ?>"
                    class="btn btn-primary">
                    <?= e(trans('backend::lang.form.save')) ?>
                </button>
                <button
                    type="button"
                    data-request="onSave"
                    data-request-data="close:1"
                    data-hotkey="ctrl+enter, cmd+enter"
                    data-load-indicator="<?= e(
                        trans('backend::lang.form.saving_name', ['name' => $formRecordName]),
                    ) ?>"
                    class="btn btn-default">
                    <?= e(trans('backend::lang.form.save_and_close')) ?>
                </button>
                <button
                    type="button"
                    class="oc-icon-trash-o btn-icon danger pull-right"
                    data-request="onDelete"
                    data-load-indicator="<?= e(
                        trans('backend::lang.form.deleting_name', ['name' => $formRecordName]),
                    ) ?>"
                    data-request-confirm="<?= e(trans('xitara.faq::lang.faqs.delete_confirm')) ?>">
                </button>
                <span class="btn-text">
                    <?= e(trans('backend::lang.form.or')) ?> <a href="<?= Backend::url(
     'xitara/faq/faq',
 ) ?>"><?= e(trans('backend::lang.form.cancel')) ?></a>
                </span>
            </div>
        </div>

    <?= Form::close() ?>

<?php else: ?>

    <p class="flash-message static error"><?= e($this->fatalError) ?></p>
    <p><a href="<?= Backend::url('xitara/faq/faq') ?>" class="btn btn-default"><?= e(
    trans('xitara.faq::lang.faqs.return_to_list'),
) ?></a></p>

<?php endif; ?>

<script>
    $.FroalaEditor.DEFAULTS = $.extend($.FroalaEditor.DEFAULTS, {
        imageDefaultAlign: 'left',
    });

    <?php if (!$this->user->hasAccess(['xitara.faq.howto'])): ?>
        $('#Form-field-Faq-group option[value="10"]').remove();
    <?php endif; ?>
</script>
