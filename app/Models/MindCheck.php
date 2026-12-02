<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MindCheck extends Model
{
    protected $table = 'mind_checks';

    protected $fillable = ['for_date', 'feeling', 'score', 'want_talk', 'note'];

    protected $casts = ['for_date' => 'date', 'want_talk' => 'boolean'];
}
