<?php Block::put('breadcrumb'); ?>
    <ul>
        <li><a href="<?= Backend::url('xitara/faq/faq') ?>"><?= e(
    trans('xitara.faq::lang.faqs.menu_label'),
) ?></a></li>
        <li><?= e(trans($this->pageTitle)) ?></li>
    </ul>
<?php Block::endPut(); ?>

<?php if (!$this->fatalError): ?>

    <div class="form-preview">
        <?= $this->formRenderPreview() ?>
    </div>

<?php else: ?>

    <p class="flash-message static error"><?= e($this->fatalError) ?></p>
    <p><a href="<?= Backend::url('xitara/faq/faq') ?>" class="btn btn-default"><?= e(
    trans('xitara.faq::lang.faqs.return_to_list'),
) ?></a></p>

<?php endif; ?>
