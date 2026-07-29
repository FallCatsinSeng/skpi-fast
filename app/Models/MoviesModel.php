<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoviesModel extends Model
{
    use HasFactory;

    protected $table = 'tm_movie';
    protected $fillable = ['title', 'director', 'yor'];
}
