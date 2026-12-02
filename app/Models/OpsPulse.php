<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpsPulse extends Model
{
    protected $table = 'ops_pulses';

    protected $fillable = ['for_date', 'open_orders', 'late', 'blocker'];

    protected $casts = ['for_date' => 'date'];
}
