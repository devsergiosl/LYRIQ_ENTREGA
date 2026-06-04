<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlanSuscripcion;

class PlanesApiController extends Controller
{
    public function index()
    {
        return PlanSuscripcion::all();
    }
}
