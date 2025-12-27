<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    //
    protected $fillable = [
        'name',
        'address',
    ];

    public function criterias() {
        return $this->belongsToMany(Criteria::class)
            ->withPivot('value')
            ->withTimestamps();
    }
}
