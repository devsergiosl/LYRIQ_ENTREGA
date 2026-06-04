<?php

namespace App\Http\Controllers;

use App\Models\PlanSuscripcion;
use Illuminate\Http\Request;

class PlanSuscripcionController extends Controller
{
    public function index(Request $request)
    {
        $planes = PlanSuscripcion::paginate(5);

        if ($request->ajax()) {
            return view('parcialPlanSuscripcion', compact('planes'))->render();
        }

        return view('planSuscripcion', compact('planes'));
    }

    public function index2()
    {
        $planes = PlanSuscripcion::all()->map(function ($plan) {
            $plan->precio_anual = $plan->precio_mensual * 12 * 0.8;
            return $plan;
        });
    
        return view('premium', compact('planes'));
    }

    public function create()
    {
        return view('nuevoPlan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'duracion' => 'required|numeric|max:50',
        ]);

        PlanSuscripcion::create($request->all());

        return redirect()->route('planSuscripcion')->with('success', 'Plan creado correctamente.');
    }

    public function edit(PlanSuscripcion $plan)
    {
        return view('editarPlan', compact('plan'));
    }

    public function update(Request $request, PlanSuscripcion $plan)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'duracion' => 'required|numeric|max:50',
        ]);

        $plan->update($request->all());
        return redirect()->route('planSuscripcion')->with('success', 'Plan actualizado correctamente.');
    }

    public function destroy(PlanSuscripcion $plan)
    {
        $plan->delete();

        return redirect()->route('planSuscripcion')->with('success', 'Plan eliminado correctamente.');
    }
}
