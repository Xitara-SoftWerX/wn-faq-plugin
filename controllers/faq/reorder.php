<?php Block::put('breadcrumb'); ?>
<ul>
    <li><a href="<?= Backend::url('system/settings') ?>"><?= e(
    trans('system::lang.settings.menu_label'),
) ?></a></li>
    <li><a href="<?= Backend::url('xitara/faq/faq') ?>"><?= e(
    trans('xitara.faq::lang.faq.reorder_title'),
) ?></a></li>
    <li><?= e(trans($this->pageTitle)) ?></li>
</ul>
<?php Block::endPut(); ?>

<?= $this->reorderRender() ?>
