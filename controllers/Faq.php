<?php

namespace Xitara\Faq\Controllers;

use Backend\Classes\Controller;
use Backend\Facades\BackendMenu;
use Winter\Storm\Database\Builder;

/**
 * FAQ backend controller.
 */
class Faq extends Controller
{
    public $requiredPermissions = ['xitara.faq.faq'];

    public $implement = [
        'Backend.Behaviors.FormController',
        'Backend.Behaviors.ListController',
        'Backend.Behaviors.ReorderController',
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Xitara.Faq', 'faq', 'faq.faq');
    }

    public function listExtendQuery(Builder $query): void
    {
        if (!$this->user->hasAccess(['xitara.faq.howto'])) {
            $query->where('group_id', '<>', 10);
        }
    }

    public function create(?int $groupId = null): void
    {
        $this->vars['howto'] = $groupId;
        $this->asExtension('FormController')->create();
    }

    public function onReorder(): void
    {
        $this->asExtension('ReorderController')->onReorder();
    }
}
