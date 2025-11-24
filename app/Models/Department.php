<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $guarded = [];
    public $timestamps = false;

    public function vacancies() {
        return $this->hasMany(Vacancy::class, 'dept_id');
    }
}
