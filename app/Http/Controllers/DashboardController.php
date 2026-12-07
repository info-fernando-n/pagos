<?php

namespace App\Http\Controllers;

use App\Models\CreditoHipotecario;
use App\Models\PagoServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Pestaña activa: 'Credito Hipotecario', 'Agua', 'Enel', 'Metrogas', 'VTR', 'Telefonia Movil Claro'
        $categoria = $request->get('categoria', 'Credito Hipotecario');
        $anioSeleccionado = $request->get('anio');
        $mesesSeleccionados = $request->get('meses', []); // Array para selección múltiple de meses

        $mesesOrden = CreditoHipotecario::MESES;

        if ($categoria === 'Credito Hipotecario') {
            $baseQuery = CreditoHipotecario::where('estado', 'Pagado');

            // 1. Gráfico Anual (Barras horizontales estilo oscuro de la izquierda)
            $pagosAnuales = CreditoHipotecario::where('estado', 'Pagado')
                ->select('anio_pago', DB::raw('SUM(monto_pagado) as total'))
                ->groupBy('anio_pago')
                ->orderByDesc('anio_pago')
                ->limit(10)
                ->get();

            $aniosDisponibles = CreditoHipotecario::select('anio_pago')
                ->distinct()->orderByDesc('anio_pago')->pluck('anio_pago');

            // Filtrar por Año y Meses si están activos
            $filteredQuery = clone $baseQuery;
            if ($anioSeleccionado) {
                $filteredQuery->where('anio_pago', $anioSeleccionado);
            }
            if (!empty($mesesSeleccionados)) {
                $filteredQuery->whereIn('mes_pago', (array) $mesesSeleccionados);
            }

            // 2. KPI Pagos Totales
            $pagosTotales = (clone $filteredQuery)->sum('monto_pagado');

            // 3. Tabla de dividendos con barras visuales (centro superior)
            $detalleCuotas = (clone $filteredQuery)
                ->orderByDesc('numero_dividendo')
                ->limit(16)
                ->get();
            $maxCuota = $detalleCuotas->max('monto_pagado') ?: 1;

            // 4. Gráfico de líneas mensual (Enero a Diciembre)
            $evolucionMensualRaw = (clone $filteredQuery)
                ->select('mes_pago', DB::raw('SUM(monto_pagado) as total'))
                ->groupBy('mes_pago')
                ->pluck('total', 'mes_pago');

        } else {
            $baseQuery = PagoServicio::where('servicio', $categoria)->where('estado', 'Pagado');

            $pagosAnuales = PagoServicio::where('servicio', $categoria)
                ->where('estado', 'Pagado')
                ->select('anio_pago', DB::raw('SUM(monto_pagado) as total'))
                ->groupBy('anio_pago')
                ->orderByDesc('anio_pago')
                ->limit(10)
                ->get();

            $aniosDisponibles = PagoServicio::where('servicio', $categoria)
                ->select('anio_pago')->distinct()->orderByDesc('anio_pago')->pluck('anio_pago');

            $filteredQuery = clone $baseQuery;
            if ($anioSeleccionado) {
                $filteredQuery->where('anio_pago', $anioSeleccionado);
            }
            if (!empty($mesesSeleccionados)) {
                $filteredQuery->whereIn('mes_pago', (array) $mesesSeleccionados);
            }

            $pagosTotales = (clone $filteredQuery)->sum('monto_pagado');

            $detalleCuotas = (clone $filteredQuery)
                ->orderByDesc('fecha_vencimiento')
                ->limit(16)
                ->get();
            $maxCuota = $detalleCuotas->max('monto_pagado') ?: 1;

            $evolucionMensualRaw = (clone $filteredQuery)
                ->select('mes_pago', DB::raw('SUM(monto_pagado) as total'))
                ->groupBy('mes_pago')
                ->pluck('total', 'mes_pago');
        }

        // Ordenar estrictamente de Enero a Diciembre para el gráfico de línea
        $evolucionMensual = collect($mesesOrden)->map(function ($mes) use ($evolucionMensualRaw) {
            return (int) ($evolucionMensualRaw[$mes] ?? 0);
        });

        $categorias = array_merge(['Credito Hipotecario'], PagoServicio::SERVICIOS);

        return view('dashboard', compact(
            'categoria',
            'categorias',
            'anioSeleccionado',
            'mesesSeleccionados',
            'aniosDisponibles',
            'mesesOrden',
            'pagosTotales',
            'pagosAnuales',
            'detalleCuotas',
            'maxCuota',
            'evolucionMensual'
        ));
    }
}
