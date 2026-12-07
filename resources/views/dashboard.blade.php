<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Pestañas de Servicios (Hipotecario + 5 Servicios Básicos) -->
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach($categorias as $cat)
                <a href="{{ route('dashboard', ['categoria' => $cat]) }}"
                   class="px-4 py-2 rounded-t-lg font-semibold text-sm transition {{ $categoria === $cat ? 'bg-[#1f4e78] text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100 border' }}">
                    {{ $cat }}
                </a>
            @endforeach

            <!-- Botón Descargar PDF del Dashboard Actual -->
            @can('exportar pdf')
            <a href="{{ route('reportes.pdf', ['categoria' => $categoria, 'anio' => $anioSeleccionado]) }}"
               class="ml-auto bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 shadow">
                <span>Exportar PDF</span>
            </a>
            @endcan
        </div>

        <!-- Encabezado Azul Corporativo estilo Imagen 2 -->
        <div class="bg-[#1f4e78] text-white px-4 py-3 font-bold text-xl rounded-t-md shadow">
            Dashboard de {{ $categoria }}
        </div>

        <!-- Barra de Segmentaciones de Datos (Año y Meses) -->
        <form method="GET" action="{{ route('dashboard') }}" id="filtroDashboard" class="bg-white border-x border-b border-gray-300 p-3 grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
            <input type="hidden" name="categoria" value="{{ $categoria }}">

            <!-- Segmentación Año de Pago -->
            <div class="lg:col-span-2 border-2 border-orange-400 rounded p-2 bg-gray-50">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold text-gray-800">Año de Pago</span>
                    @if($anioSeleccionado)
                        <a href="{{ route('dashboard', ['categoria' => $categoria]) }}" title="Borrar filtro" class="text-xs text-red-600 font-bold hover:underline">✕</a>
                    @endif
                </div>
                <select name="anio" onchange="this.form.submit()" class="w-full text-sm border-gray-300 rounded py-1">
                    <option value="">Todos los años</option>
                    @foreach($aniosDisponibles as $anio)
                        <option value="{{ $anio }}" {{ $anioSeleccionado == $anio ? 'selected' : '' }}>{{ $anio }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Segmentación Mes de Pago (Botones Naranjos Enero - Diciembre) -->
            <div class="lg:col-span-10 border-2 border-orange-400 rounded p-2 bg-gray-50">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold text-gray-800">Mes de Pago (Selección múltiple)</span>
                    @if(!empty($mesesSeleccionados))
                        <a href="{{ route('dashboard', ['categoria' => $categoria, 'anio' => $anioSeleccionado]) }}" class="text-xs text-red-600 font-bold hover:underline">Limpiar meses</a>
                    @endif
                </div>
                <div class="grid grid-cols-3 sm:grid-cols-6 lg:grid-cols-12 gap-1">
                    @foreach($mesesOrden as $mes)
                        @php $activo = in_array($mes, (array) $mesesSeleccionados); @endphp
                        <label class="cursor-pointer text-center text-xs font-semibold py-1.5 px-1 rounded transition select-none
                            {{ $activo ? 'bg-orange-700 text-white ring-2 ring-orange-900' : 'bg-[#f48c36] hover:bg-orange-500 text-white' }}">
                            <input type="checkbox" name="meses[]" value="{{ $mes }}" class="hidden"
                                   onchange="this.form.submit()" {{ $activo ? 'checked' : '' }}>
                            {{ $mes }}
                        </label>
                    @endforeach
                </div>
            </div>
        </form>

        <!-- Fila KPI Pagos Totales -->
        <div class="bg-white border-x border-b border-gray-300 px-4 py-2 flex items-center gap-6">
            <span class="text-sm font-semibold text-gray-700">Pagos Totales</span>
            <span class="text-lg font-extrabold text-gray-900">
                $ {{ number_format($pagosTotales, 0, ',', '.') }}
            </span>
        </div>

        <!-- Cuerpo Principal del Dashboard -->
        <div class="grid grid-cols-1 lg:grid-cols-12 bg-white border-x border-b border-gray-300 shadow-lg">

            <!-- Panel Izquierdo: Gráfico Barras Horizontales Fondo Oscuro -->
            <div class="lg:col-span-4 bg-[#3b3b3b] p-4 text-white flex flex-col justify-between">
                <h3 class="text-center font-bold text-base mb-2 text-gray-200">
                    Pago {{ $categoria }} Anual
                </h3>
                <div class="relative h-[460px]">
                    <canvas id="chartAnual"></canvas>
                </div>
            </div>

            <!-- Panel Derecho: Tablas con Barras + Gráfico de Línea Mensual -->
            <div class="lg:col-span-8 flex flex-col">

                <!-- Tablas superiores lado a lado con barras visuales -->
                <div class="bg-[#d9d9d9] p-3 border-b border-gray-400">
                    @php
                        $mitades = $detalleCuotas->chunk(ceil(max($detalleCuotas->count(), 1) / 2));
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($mitades as $bloque)
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="border-b border-gray-500 text-gray-800 italic">
                                    <th class="text-center py-1">{{ $categoria === 'Credito Hipotecario' ? 'N° Dividendo' : 'Mes / Año' }}</th>
                                    <th class="text-right py-1 pr-2">Pagos</th>
                                    <th class="text-left py-1 pl-2">Gráficos</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-300">
                                @foreach($bloque as $item)
                                @php $porcentaje = ($item->monto_pagado / $maxCuota) * 100; @endphp
                                <tr>
                                    <td class="text-center py-1 font-medium text-gray-900">
                                        {{ $categoria === 'Credito Hipotecario' ? $item->numero_dividendo : $item->mes_pago . ' ' . $item->anio_pago }}
                                    </td>
                                    <td class="text-right py-1 pr-2 font-semibold text-gray-900">
                                        $ {{ number_format($item->monto_pagado, 0, ',', '.') }}
                                    </td>
                                    <td class="py-1 pl-2 w-1/3">
                                        <div class="w-full bg-gray-300 h-3.5">
                                            <div class="bg-[#2f5597] h-3.5" style="width: {{ $porcentaje }}%"></div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endforeach
                    </div>
                </div>

                <!-- Gráfico Inferior Derecho: Evolución Mensual (Enero a Diciembre) -->
                <div class="p-4 bg-white flex-1">
                    <h3 class="text-center font-bold text-gray-700 text-base mb-2">{{ $categoria }}</h3>
                    <div class="relative h-[260px]">
                        <canvas id="chartMensual"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. Gráfico de Barras Horizontales Anual (Estilo Oscuro + Borde Naranja)
        const ctxAnual = document.getElementById('chartAnual').getContext('2d');
        new Chart(ctxAnual, {
            type: 'bar',
            data: {
                labels: @json($pagosAnuales->pluck('anio_pago')),
                datasets: [{
                    label: 'Total Pagado ($)',
                    data: @json($pagosAnuales->pluck('total')),
                    backgroundColor: 'rgba(244, 140, 54, 0.25)',
                    borderColor: '#f48c36',
                    borderWidth: 2,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => '$ ' + Number(ctx.raw).toLocaleString('es-CL')
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#d1d5db',
                            callback: (val) => '$' + Number(val).toLocaleString('es-CL')
                        },
                        grid: { color: '#525252' }
                    },
                    y: {
                        ticks: { color: '#e5e7eb', font: { weight: 'bold' } },
                        grid: { color: '#525252' }
                    }
                }
            }
        });

        // 2. Gráfico de Línea Mensual (Enero a Diciembre - Verde Oliva)
        const ctxMensual = document.getElementById('chartMensual').getContext('2d');
        new Chart(ctxMensual, {
            type: 'line',
            data: {
                labels: @json($mesesOrden),
                datasets: [{
                    label: '{{ $categoria }}',
                    data: @json($evolucionMensual),
                    borderColor: '#8eb14b',
                    backgroundColor: '#8eb14b',
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => '$ ' + Number(ctx.raw).toLocaleString('es-CL')
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: (val) => '$' + Number(val).toLocaleString('es-CL')
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
