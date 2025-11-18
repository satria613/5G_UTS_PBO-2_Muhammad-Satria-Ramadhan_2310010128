<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class agenda extends Model
{
    protected $table = "agenda";
    protected $fillable = [
        'title',
        'keterangan',
        'is_done'
    ];

    public $timestamps = true;

}
