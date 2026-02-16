<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UxTool extends Model
{
    use HasFactory;

    protected $fillable = [
        'ux_stage_id',
        'title',
        'content',
        'order',
    ];

    public function stage()
    {
        return $this->belongsTo(UxStage::class, 'ux_stage_id');
    }
}
