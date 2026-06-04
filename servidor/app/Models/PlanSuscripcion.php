<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanSuscripcion extends Model
{
    use HasFactory;

    protected $table = 'planes_suscripcion';

    protected $primaryKey = 'id';

    protected $fillable = ['nombre', 'precio', 'duracion'];
}
