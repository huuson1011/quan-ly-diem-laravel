<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diem extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function sinhvien()
    {
        return $this->belongsTo(NguyenHuuSon::class, 'nguyen_huu_son_id');
    }
}