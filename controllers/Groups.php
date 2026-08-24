<?php

namespace Xitara\Faq\Controllers;

use Backend\Classes\Controller;
use Backend\Facades\BackendMenu;

/**
 * FAQ groups backend controller.
 */
class Groups extends Controller
{
    public $requiredPermissions = ['xitara.faq.group'];

    public $implement = ['Backend.Behaviors.FormController', 'Backend.Behaviors.ListController'];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Xitara.Faq', 'faq', 'faq.groups');
    }

    public function getListConfig(): string
    {
        return $this->listConfig;
    }
}
