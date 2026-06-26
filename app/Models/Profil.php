<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['sejarah', 'visi', 'misi', 'tujuan', 'struktur_organisasi_image'])]
class Profil extends Model
{
    use HasFactory;

    protected $table = 'profil';
}
