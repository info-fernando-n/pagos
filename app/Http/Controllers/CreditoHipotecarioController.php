<?php

namespace App\Http\Controllers;

use App\Models\CreditoHipotecario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CreditoHipotecarioController extends Controller
{
    public function index(Request $request)
    {
        $query = CreditoHipotecario::query();

        if ($request->filled('numero_dividendo')) {
            $query->where('numero_dividendo', $request->numero_dividendo);
        }
        if ($request->filled('numero_credito')) {
            $query->where('numero_credito', $request->numero_credito);
        }
        if ($request->filled('mes_pago')) {
            $query->where('mes_pago', $request->mes_pago);
        }
        if ($request->filled('anio_pago')) {
            $query->where('anio_pago', $request->anio_pago);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $dividendos = $query->orderByDesc('numero_dividendo')->paginate(25)->withQueryString();

        $aniosDisponibles = CreditoHipotecario::select('anio_pago')->distinct()->orderByDesc('anio_pago')->pluck('anio_pago');
        $creditosDisponibles = CreditoHipotecario::select('numero_credito')->distinct()->pluck('numero_credito');
        $meses = CreditoHipotecario::MESES;

        return view('hipotecario.index', compact(
            'dividendos',
            'aniosDisponibles',
            'creditosDisponibles',
            'meses'
        ));
    }

    public function create()
    {
        $siguienteDividendo = (CreditoHipotecario::max('numero_dividendo') ?? 0) + 1;
        $meses = CreditoHipotecario::MESES;

        return view('hipotecario.create', compact('siguienteDividendo', 'meses'));
    }

    public function store(Request $request)
    {
        if ($request->input('fecha_actual') === '') {
            $request->merge(['fecha_actual' => null]);
        }

        $validated = $request->validate([
            'numero_dividendo' => 'required|integer|min:1|max:600|unique:credito_hipotecarios,numero_dividendo',
            'numero_credito' => 'required|string|max:50',
            'fecha_vencimiento' => 'required|date',
            'fecha_actual' => 'nullable|date',
            'mes_pago' => 'required|in:' . implode(',', CreditoHipotecario::MESES),
            'anio_pago' => 'required|integer|min:2007|max:2035',
            'monto_pagado' => 'required|numeric|min:0',
            'estado' => 'required|in:Pagado,Pendiente',
        ]);

        $validated['user_id'] = Auth::id();
        CreditoHipotecario::create($validated);

        return redirect()->route('hipotecario.index')
            ->with('success', 'Dividendo hipotecario registrado correctamente.');
    }

    public function show(CreditoHipotecario $hipotecario)
    {
        return view('hipotecario.show', compact('hipotecario'));
    }

    public function edit(CreditoHipotecario $hipotecario)
    {
        $meses = CreditoHipotecario::MESES;

        return view('hipotecario.edit', compact('hipotecario', 'meses'));
    }

    public function update(Request $request, CreditoHipotecario $hipotecario)
    {
        if ($request->input('fecha_actual') === '') {
            $request->merge(['fecha_actual' => null]);
        }

        $validated = $request->validate([
            'numero_dividendo' => 'required|integer|min:1|max:600|unique:credito_hipotecarios,numero_dividendo,' . $hipotecario->id,
            'numero_credito' => 'required|string|max:50',
            'fecha_vencimiento' => 'required|date',
            'fecha_actual' => 'nullable|date',
            'mes_pago' => 'required|in:' . implode(',', CreditoHipotecario::MESES),
            'anio_pago' => 'required|integer|min:2007|max:2035',
            'monto_pagado' => 'required|numeric|min:0',
            'estado' => 'required|in:Pagado,Pendiente',
        ]);

        $hipotecario->update($validated);

        return redirect()->route('hipotecario.index')
            ->with('success', 'Dividendo N° ' . $hipotecario->numero_dividendo . ' actualizado correctamente.');
    }

    public function destroy(CreditoHipotecario $hipotecario)
    {
        $num = $hipotecario->numero_dividendo;
        $hipotecario->delete();

        return redirect()->route('hipotecario.index')
            ->with('success', 'Dividendo N° ' . $num . ' eliminado del historial.');
    }
}
