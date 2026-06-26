<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['image', 'caption', 'album'])]
class Galeri extends Model
{
    use HasFactory;

    protected $table = 'galeri';
}
