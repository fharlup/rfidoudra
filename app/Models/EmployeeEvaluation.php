<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeEvaluation extends Model
{
    protected $fillable = [
        'employee_id',
        'evaluation_category_id',
        'skor',
        'keterangan',
        'periode'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function evaluationCategory()
    {
        return $this->belongsTo(EvaluationCategory::class);
    }
}
