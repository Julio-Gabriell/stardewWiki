<?php

namespace App\Models;

use App\Models\Source;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    public function sources()
    {
        return $this->belongsToMany(Source::class);
    }
}
