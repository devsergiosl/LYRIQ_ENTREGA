<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuarios extends Model
{
    use HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'plan_id'
    ];

    public function plan()
    {
        return $this->belongsTo(PlanSuscripcion::class, 'plan_id', 'id'); 
    }
}
