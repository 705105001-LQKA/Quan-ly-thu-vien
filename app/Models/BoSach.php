<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoSach extends Model
{
    protected $table = 'bo_sach';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'ten_bo_sach', 'anh', 'mo_ta'];

    public function saches()
    {
        return $this->hasMany(Sach::class, 'bo_sach_id', 'id');
    }
}

