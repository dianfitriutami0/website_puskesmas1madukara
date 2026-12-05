<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintMechanism extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'lead_text',
        'points',
        'pdf_file',
    ];
}