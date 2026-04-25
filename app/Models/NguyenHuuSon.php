<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NguyenHuuSon extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function diems()
    {
        return $this->hasMany(Diem::class);
    }
}