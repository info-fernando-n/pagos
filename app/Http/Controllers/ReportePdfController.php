<?php

namespace App\Http\Controllers;

use App\Models\CreditoHipotecario;
use App\Models\PagoServicio;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportePdfController extends Controller
{
    public function exportar(Request $request)
    {
        $categoria = $request->get('categoria', 'Credito Hipotecario');
        $anio = $request->get('anio');
        $mes = $request->get('mes');

        if ($categoria === 'Credito Hipotecario') {
            $query = CreditoHipotecario::query();
            if ($anio) $query->where('anio_pago', $anio);
            if ($mes) $query->where('mes_pago', $mes);
            $registros = $query->orderBy('numero_dividendo')->get();
        } else {
            $query = PagoServicio::where('servicio', $categoria);
            if ($anio) $query->where('anio_pago', $anio);
            if ($mes) $query->where('mes_pago', $mes);
            $registros = $query->orderBy('fecha_vencimiento')->get();
        }

        $totalPagado = $registros->where('estado', 'Pagado')->sum('monto_pagado');
        $totalPendiente = $registros->where('estado', 'Pendiente')->sum('monto_pagado');

        $pdf = Pdf::loadView('pdf.resumen_pagos', compact(
            'categoria', 'anio', 'mes', 'registros', 'totalPagado', 'totalPendiente'
        ))->setPaper('letter', 'portrait');

        $nombreArchivo = 'Resumen_' . str_replace(' ', '_', $categoria) . '_' . ($anio ?? 'Historico') . '.pdf';
        return $pdf->download($nombreArchivo);
    }
}