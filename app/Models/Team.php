<?php

namespace App\Models;

use App\Traits\Trans;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use Trans;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'position' => 'array',
        ];
    }

}
