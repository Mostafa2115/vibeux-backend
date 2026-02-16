<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UxStage extends Model
{
    use HasFactory;

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'project_id',
        'name',       // enum: empathize, define, ideate, prototype, test
        'order',      // ترتيب المرحلة
        'is_active',  // حالة التفعيل
        'steps',      // array من خطوات المرحلة
    ];

    // تحويل steps من JSON إلى array تلقائيًا
    protected $casts = [
        'steps' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * العلاقة بالمشروع
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * العلاقة بالأدوات المرتبطة بالمرحلة
     */
    public function tools()
    {
        return $this->hasMany(UxTool::class, 'ux_stage_id', 'id')->orderBy('order');
    }
}
