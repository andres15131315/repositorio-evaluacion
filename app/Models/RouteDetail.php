<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RouteDetail extends Model
{
    use HasFactory;

    public function statistic()
    {
        return $this->belongsTo(Statistic::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}
