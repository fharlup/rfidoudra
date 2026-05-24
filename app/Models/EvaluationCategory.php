<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationCategory extends Model
{
   protected $fillable = ['nama_kategori', 'deskripsi'];

    // Relasi (Opsional untuk sekarang, tapi siapkan untuk penilaian nanti)
    public function evaluations()
    {
        return $this->hasMany(EmployeeEvaluation::class);
    } 
}
