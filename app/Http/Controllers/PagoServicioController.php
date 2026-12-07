<?php

namespace App\Http\Controllers;

use App\Models\PagoServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PagoServicioController extends Controller
{
    public function index(Request $request)
    {
        $query = PagoServicio::query();

        if ($request->filled('servicio')) {
            $query->where('servicio', $request->servicio);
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

        $pagos = $query->orderByDesc('anio_pago')
            ->orderByDesc('fecha_vencimiento')
            ->paginate(25)
            ->withQueryString();

        $servicios = PagoServicio::SERVICIOS;
        $meses = PagoServicio::MESES;
        $aniosDisponibles = PagoServicio::select('anio_pago')
            ->distinct()
            ->orderByDesc('anio_pago')
            ->pluck('anio_pago');

        return view('servicios.index', compact('pagos', 'servicios', 'meses', 'aniosDisponibles'));
    }

    public function create(Request $request)
    {
        $servicios = PagoServicio::SERVICIOS;
        $meses = PagoServicio::MESES;
        $servicioPreseleccionado = $request->get('servicio', 'Agua');

        if (!in_array($servicioPreseleccionado, $servicios, true)) {
            $servicioPreseleccionado = 'Agua';
        }

        return view('servicios.create', compact('servicios', 'meses', 'servicioPreseleccionado'));
    }

    public function store(Request $request)
    {
        if ($request->input('fecha_actual') === '') {
            $request->merge(['fecha_actual' => null]);
        }

        $validated = $request->validate([
            'servicio' => 'required|in:' . implode(',', PagoServicio::SERVICIOS),
            'numero_cliente' => 'nullable|string|max:50',
            'numero_boleta' => 'nullable|string|max:50',
            'fecha_vencimiento' => 'required|date',
            'fecha_actual' => 'nullable|date',
            'mes_pago' => 'required|in:' . implode(',', PagoServicio::MESES),
            'anio_pago' => 'required|integer|min:2007|max:2035',
            'monto_pagado' => 'required|numeric|min:0',
            'estado' => 'required|in:Pagado,Pendiente',
        ]);

        $validated['user_id'] = Auth::id();
        PagoServicio::create($validated);

        return redirect()->route('servicios.index', ['servicio' => $validated['servicio']])
            ->with('success', 'Boleta de ' . $validated['servicio'] . ' registrada correctamente.');
    }

    public function show(PagoServicio $servicio)
    {
        return view('servicios.show', compact('servicio'));
    }

    public function edit(PagoServicio $servicio)
    {
        $servicios = PagoServicio::SERVICIOS;
        $meses = PagoServicio::MESES;

        return view('servicios.edit', compact('servicio', 'servicios', 'meses'));
    }

    public function update(Request $request, PagoServicio $servicio)
    {
        if ($request->input('fecha_actual') === '') {
            $request->merge(['fecha_actual' => null]);
        }

        $validated = $request->validate([
            'servicio' => 'required|in:' . implode(',', PagoServicio::SERVICIOS),
            'numero_cliente' => 'nullable|string|max:50',
            'numero_boleta' => 'nullable|string|max:50',
            'fecha_vencimiento' => 'required|date',
            'fecha_actual' => 'nullable|date',
            'mes_pago' => 'required|in:' . implode(',', PagoServicio::MESES),
            'anio_pago' => 'required|integer|min:2007|max:2035',
            'monto_pagado' => 'required|numeric|min:0',
            'estado' => 'required|in:Pagado,Pendiente',
        ]);

        $servicio->update($validated);

        return redirect()->route('servicios.index', ['servicio' => $validated['servicio']])
            ->with('success', 'Boleta de ' . $validated['servicio'] . ' actualizada correctamente.');
    }

    public function destroy(PagoServicio $servicio)
    {
        $tipo = $servicio->servicio;
        $servicio->delete();

        return redirect()->route('servicios.index', ['servicio' => $tipo])
            ->with('success', 'Boleta eliminada correctamente.');
    }
}
