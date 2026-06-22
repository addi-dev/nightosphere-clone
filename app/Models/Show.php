<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Show extends Model
{
    use HasFactory;
    public function studio() {
        return $this->belongsTo(Studio::class);
    }
    public function genres () {
        return $this->belongsToMany(Genre::class,'show_genres');
    }
    public function authors() {
        return $this->belongsToMany(Author::class,'show_authors');
    }
    public function seasons() {
        return $this->hasMany(Season::class);
    }
    public function episodes() {
        return $this->hasManyThrough(Episode::class,Season::class);
    }
}
