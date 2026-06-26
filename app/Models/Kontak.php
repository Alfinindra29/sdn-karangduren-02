<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama', 'email', 'pesan'])]
class Kontak extends Model
{
    use HasFactory;

    protected $table = 'kontak';
}
