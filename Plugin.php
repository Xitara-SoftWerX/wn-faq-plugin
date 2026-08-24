<?php

namespace Xitara\Faq;

use Backend\Facades\Backend;
use Backend\Facades\BackendMenu;
use Illuminate\Support\Facades\App;
use ReflectionObject;
use System\Classes\PluginBase;
use Winter\Storm\Support\Facades\Event;
use Xitara\Nexus\Plugin as NexusPlugin;

/**
 * FAQ plugin registration.
 */
class Plugin extends PluginBase
{
    /**
     * @var array Plugin dependencies
     */
    public $require = ['Xitara.Nexus'];

    /**
     * Returns information about this plugin.
     */
    public function pluginDetails(): array
    {
        return [
            'name' => 'xitara.faq::lang.plugin.name',
            'description' => 'xitara.faq::lang.plugin.description',
            'author' => 'Xitara Websolution',
            'homepage' => 'https://xitara.net',
            'icon' => 'icon-question-circle',
        ];
    }

    /**
     * Registers the Nexus backend sidebar for this plugin.
     */
    public function register(): void
    {
        BackendMenu::registerContextSidenavPartial(
            'Xitara.Faq',
            'faq',
            '$/xitara/nexus/partials/_sidebar.htm',
        );
    }

    /**
     * Connects the plugin's backend context to the Nexus menu.
     */
    public function boot(): void
    {
        if (!App::runningInBackend()) {
            return;
        }

        Event::listen('backend.page.beforeDisplay', function ($controller): void {
            $namespace = (new ReflectionObject($controller))->getNamespaceName();

            if ($namespace === 'Xitara\Faq\Controllers') {
                NexusPlugin::getSideMenu('Xitara.Faq', 'faq');
            }
        });
    }

    /**
     * Registers frontend components provided by this plugin.
     */
    public function registerComponents(): array
    {
        return [
            \Xitara\Faq\Components\FaqList::class => 'faqList',
        ];
    }

    /**
     * Registers backend permissions provided by this plugin.
     */
    public function registerPermissions(): array
    {
        return [
            'xitara.faq.faq' => [
                'tab' => 'PmFaq',
                'label' => 'FAQs verwalten',
                'order' => 90,
            ],
            'xitara.faq.group' => [
                'tab' => 'PmFaq',
                'label' => 'Gruppen verwalten',
                'order' => 91,
            ],
            'xitara.faq.howto' => [
                'tab' => 'PmFaq',
                'label' => 'HowTo\'s verwalten',
                'order' => 92,
            ],
        ];
    }

    /**
     * Registers the backend navigation source consumed by Nexus.
     */
    public function registerNavigation(): array
    {
        return [
            'faq' => [
                'label' => 'xitara.faq::lang.plugin.name::hidden',
                'url' => Backend::url('xitara/faq/faq'),
                'icon' => 'icon-question-circle',
                'permissions' => ['xitara.faq.*'],
                'order' => 500,
            ],
        ];
    }

    /**
     * Provides the legacy menu contribution format supported by Nexus.
     */
    public static function injectSideMenu(): array
    {
        $order = NexusPlugin::getMenuOrder('xitara.faq');

        return [
            'faq.faq' => [
                'label' => 'xitara.faq::lang.submenu.faqs',
                'url' => Backend::url('xitara/faq/faq'),
                'icon' => 'icon-question-circle',
                'permissions' => ['xitara.faq.faq'],
                'attributes' => [
                    'group' => 'xitara.faq::lang.submenu.name',
                ],
                'order' => $order,
            ],
            'faq.groups' => [
                'label' => 'xitara.faq::lang.submenu.groups',
                'url' => Backend::url('xitara/faq/groups'),
                'icon' => 'icon-folder-open',
                'permissions' => ['xitara.faq.group'],
                'attributes' => [
                    'group' => 'xitara.faq::lang.submenu.name',
                ],
                'order' => $order + 1,
            ],
        ];
    }
}
