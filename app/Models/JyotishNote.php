<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JyotishNote extends Model
{
    protected $table = 'jyotish_notes';

    protected $fillable = ['client_name', 'birth_label', 'asked_on', 'question', 'rashi', 'follow_up', 'remark'];

    protected $casts = ['asked_on' => 'date', 'follow_up' => 'boolean'];
}
