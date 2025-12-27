<?php

namespace App\Models;

use App\Models\Alternative;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    //
    protected $fillable = [
        'title',
        'description',
        'weight',
        'type',
    ];

    public function alternatives()
    {
        return $this->belongsToMany(Alternative::class)
            ->withPivot('value')
            ->withTimestamps();
    }
}
