<?php

namespace Xitara\Faq\Models;

use System\Models\File;
use Winter\Storm\Database\Model;
use Winter\Storm\Database\Traits\Sortable;
use Winter\Storm\Database\Traits\Validation;

/**
 * FAQ model.
 */
class Faq extends Model
{
    use Sortable;
    use Validation;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'xitara_faq_faqs';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'question' => 'required',
    ];

    /**
     * @var array Guarded fields
     */
    protected $guarded = ['*'];

    /**
     * @var array Fillable fields
     */
    protected $fillable = [];

    /**
     * @var array Relations
     */
    public $belongsTo = [
        'group' => [Groups::class],
    ];

    public $attachMany = [
        'images' => [File::class, 'delete' => true, 'public' => true],
    ];
}
