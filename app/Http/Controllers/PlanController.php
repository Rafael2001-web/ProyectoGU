<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class PlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->hasRole('admin')) {
            $planes = Plan::all();
        } elseif (Auth::user()->hasRole('revisor')) {
            $planes = Plan::where('estado', '!=', 'aprobado')->get();
        } else {
            $planes = Plan::where('user_id', Auth::id())->get();
        }

        return view('planes.index', compact('planes'));
    }

    public function create()
    {
        $this->authorize('create', Plan::class);
        return view('planes.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Plan::class);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'codigo' => 'required|string|max:50|unique:planes',
        ]);

        Plan::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'codigo' => $request->codigo,
            'estado' => 'desaprobado',
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('planes.index')
                        ->with('success', 'Plan creado exitosamente. Espera aprobación.');
    }

    public function show(Plan $plan)
    {
        return view('planes.show', compact('plan'));
    }

    public function edit(Plan $plan)
    {
        $this->authorize('update', $plan);
        return view('planes.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $this->authorize('update', $plan);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'codigo' => 'required|string|max:50|unique:planes,codigo,'.$plan->id,
        ]);

        $plan->update($request->only(['nombre', 'descripcion', 'codigo']));

        return redirect()->route('planes.index')
                        ->with('success', 'Plan actualizado exitosamente.');
    }

    public function destroy(Plan $plan)
    {
        $this->authorize('delete', $plan);
        $plan->delete();

        return redirect()->route('planes.index')
                        ->with('success', 'Plan eliminado exitosamente.');
    }

    public function approve(Plan $plan)
    {
        $this->authorize('approve', $plan);
        $plan->update(['estado' => 'aprobado']);

        return redirect()->route('planes.index')
                        ->with('success', 'Plan aprobado exitosamente.');
    }

    public function reject(Plan $plan)
    {
        $this->authorize('approve', $plan);
        $plan->update(['estado' => 'desaprobado']);

        return redirect()->route('planes.index')
                        ->with('success', 'Plan desaprobado exitosamente.');
    }
}
