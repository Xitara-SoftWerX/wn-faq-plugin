<?php

namespace Xitara\Faq\Components;

use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\Lang;
use Xitara\Faq\Models\Faq;
use Xitara\Faq\Models\Groups;

class FaqList extends ComponentBase
{
    public function componentDetails(): array
    {
        return [
            'name' => 'FAQ-Liste',
            'description' => 'Ausgabe der FAQs nach Gruppe.',
        ];
    }

    public function defineProperties(): array
    {
        return [
            'group' => [
                'title' => 'xitara.faq::lang.faq.group',
                'description' => 'xitara.faq::lang.description.group',
                'type' => 'dropdown',
                'placeholder' => 'xitara.faq::lang.groups.placeholder',
            ],
        ];
    }

    public function getGroupOptions(): array
    {
        return [
            'all' => Lang::get('xitara.faq::lang.groups.all'),
        ] + Groups::query()->orderBy('name')->pluck('name', 'id')->all();
    }

    public function onRender(): void
    {
        $query = Faq::query()->where('active', true)->orderBy('sort_order');

        $group = $this->property('group');

        if ($group === 'all') {
            $groupIds = Groups::query()->where('is_all', true)->pluck('id');

            $query->whereIn('group_id', $groupIds);
        } else {
            $query->where('group_id', $group);
        }

        $this->page['faqList'] = $query->get();
    }
}
