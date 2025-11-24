<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registrant extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function vacancy() {
        return $this->belongsTo(Vacancy::class, 'id_lowongan');
    }
}