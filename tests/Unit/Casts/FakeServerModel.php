<?php

namespace Tests\Unit\Casts;

use Illuminate\Database\Eloquent\Model;

class FakeServerModel extends Model
{
    protected $guarded = [];

    protected $table = 'servers';
}
