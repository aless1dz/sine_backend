<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasStatus;

class Rol extends Model
{
    use HasFactory, HasStatus;

    protected $table = 'rols';
    protected $fillable = ['nombre', 'status'];

    public function users()
    {
        return $this->hasMany(User::class, 'rols_id');
    }
}
