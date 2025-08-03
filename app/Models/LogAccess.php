<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogAccess extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'email',
        'name',
        'ip_address',
        'sent_at',
    ];

    /**
     * (Optionnel) Relation avec Document
     */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }//
}
