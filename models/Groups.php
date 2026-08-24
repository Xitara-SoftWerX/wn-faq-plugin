<?php

namespace Xitara\Faq\Models;

use Winter\Storm\Database\Model;

/**
 * FAQ group model.
 */
class Groups extends Model
{
    /**
     * @var string The database table used by the model.
     */
    public $table = 'xitara_faq_groups';

    /**
     * @var array Guarded fields
     */
    protected $guarded = ['*'];

    /**
     * @var array Fillable fields
     */
    protected $fillable = [];
}
