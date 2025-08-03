<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    // Liste des attributs pouvant être remplis en masse
    protected $fillable = [
        'titre',
        'url_sharepoint',
    ];//
}
