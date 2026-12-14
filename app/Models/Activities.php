<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['entity_id', 'saled_id', 'segment', 'visit_date', 'status'])]

class Activities extends Model
{
    /** @use HasFactory<\Database\Factories\ActivitiesFactory> */
    use HasFactory;

    public function sales(){
        return $this->belongsTo(Sales::class);
    }

    public function entity() {
        return $this->belongsTo(Entities::class);
    }
}
