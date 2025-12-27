<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rank extends Model
{
    //
    protected $fillable = [
        'alternative_id',
        'score',
    ];

    public function alternative()
    {
        return $this->belongsTo(Alternative::class);
    }
}
