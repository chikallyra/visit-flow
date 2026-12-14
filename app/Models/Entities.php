<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'type', 'segment', 'region'])]
class Entities extends Model
{
    /** @use HasFactory<\Database\Factories\EntitiesFactory> */
    use HasFactory;

    public function activity(){
        return $this->hasMany(Activities::class);
    }
}
