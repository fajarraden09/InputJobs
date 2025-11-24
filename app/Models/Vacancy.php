<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function department() {
        return $this->belongsTo(Department::class, 'dept_id');
    }
    public function registrants() {
        return $this->hasMany(Registrant::class, 'id_lowongan');
    }
}