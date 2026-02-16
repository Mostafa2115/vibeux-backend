<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects'; // اختياري لو الاسم طبيعي

    protected $fillable = [
        'name',
        'description',
        'status',
        'user_id',
        'start_date',
        'end_date',
        'document'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
