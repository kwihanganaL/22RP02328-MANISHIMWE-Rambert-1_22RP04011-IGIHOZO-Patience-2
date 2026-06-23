<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectModel extends Model
{

    protected $table = 'project';
    protected $fillable=[
        'name',
        'author',
        'description',
        'url'

    ];


}
