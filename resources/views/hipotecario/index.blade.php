<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
            <h2 class="text-xl font-bold text-gray-800">Historial de Dividendos - Crédito Hipotecario (2007 - 2035)</h2>
            <div class="flex gap-2">
                @can('exportar pdf')
                <a href="{{ route('reportes.pdf', ['categoria' => 'Credito Hipotecario', 'anio' => request('anio_pago'), 'mes' => request('mes_pago')]) }}"
                   class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-semibold">
                    Descargar PDF
                </a>
                @endcan

                @can('crear hipotecario')
                <a href="{{ route('hipotecario.create') }}"
                   class="bg-[#1f4e78] hover:bg-blue-900 text-white px-4 py-2 rounded text-sm font-semibold">
                    + Ingresar Dividendo
                </a>
                @endcan
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulario de Filtros en Encabezados -->
        <form method="GET" action="{{ route('hipotecario.index') }}" class="overflow-x-auto bg-white shadow border border-gray-400">
            <table class="min-w-full border-collapse text-xs">
                <thead>
                    <tr class="bg-[#2f5597] text-white">
                        <th class="border border-gray-400 px-2 py-2">
                            <div class="flex flex-col gap-1">
                                <span>N° Dividendo</span>
                                <input type="number" name="numero_dividendo" value="{{ request('numero_dividendo') }}"
                                       placeholder="Todos..." onchange="this.form.submit()"
                                       class="text-gray-900 text-xs px-1 py-0.5 rounded bg-gray-100">
                            </div>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">
                            <div class="flex flex-col gap-1">
                                <span>N° Crédito Hipotecario</span>
                                <select name="numero_credito" onchange="this.form.submit()" class="text-gray-900 text-xs py-0.5 rounded bg-gray-100">
                                    <option value="">Todos</option>
                                    @foreach($creditosDisponibles as $cred)
                                        <option value="{{ $cred }}" {{ request('numero_credito') == $cred ? 'selected' : '' }}>{{ $cred }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">Fec. Venc</th>
                        <th class="border border-gray-400 px-2 py-2">Fec. Actual</th>
                        <th class="border border-gray-400 px-2 py-2">
                            <div class="flex flex-col gap-1">
                                <span>Mes de Pago</span>
                                <select name="mes_pago" onchange="this.form.submit()" class="text-gray-900 text-xs py-0.5 rounded bg-gray-100">
                                    <option value="">Todos</option>
                                    @foreach($meses as $m)
                                        <option value="{{ $m }}" {{ request('mes_pago') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">
                            <div class="flex flex-col gap-1">
                                <span>Año de Pago</span>
                                <select name="anio_pago" onchange="this.form.submit()" class="text-gray-900 text-xs py-0.5 rounded bg-gray-100">
                                    <option value="">Todos</option>
                                    @foreach($aniosDisponibles as $a)
                                        <option value="{{ $a }}" {{ request('anio_pago') == $a ? 'selected' : '' }}>{{ $a }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">Total pagado por Año</th>
                        <th class="border border-gray-400 px-2 py-2">
                            <div class="flex flex-col gap-1">
                                <span>Estado</span>
                                <select name="estado" onchange="this.form.submit()" class="text-gray-900 text-xs py-0.5 rounded bg-gray-100">
                                    <option value="">Todos</option>
                                    <option value="Pagado" {{ request('estado') == 'Pagado' ? 'selected' : '' }}>Pagado</option>
                                    <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                </select>
                            </div>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">
                            Acciones
                            @if(request()->anyFilled(['numero_dividendo','numero_credito','mes_pago','anio_pago','estado']))
                                <a href="{{ route('hipotecario.index') }}" class="block text-[10px] text-yellow-300 underline">Limpiar</a>
                            @endif
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dividendos as $index => $div)
                    <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#d9d9d9]' }} hover:bg-blue-50 text-gray-900">
                        <td class="border border-gray-400 px-2 py-1 text-center font-medium">{{ $div->numero_dividendo }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $div->numero_credito }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $div->fecha_vencimiento->format('d-m-Y') }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $div->fecha_actual ? $div->fecha_actual->format('d-m-Y') : '-' }}</td>
                        <td class="border border-gray-400 px-2 py-1">{{ $div->mes_pago }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $div->anio_pago }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-right font-semibold">$ {{ number_format($div->monto_pagado, 0, ',', '.') }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">
                            <span class="px-2 py-0.5 rounded font-semibold {{ $div->estado === 'Pagado' ? 'text-green-800 bg-green-200' : 'text-amber-800 bg-amber-200' }}">
                                {{ $div->estado }}
                            </span>
                        </td>
                        <td class="border border-gray-400 px-2 py-1 text-center whitespace-nowrap">
                            <a href="{{ route('hipotecario.show', $div) }}" class="text-blue-700 hover:underline mr-1">Ver</a>
                            @can('editar hipotecario')
                            <a href="{{ route('hipotecario.edit', $div) }}" class="text-amber-700 hover:underline mr-1">Editar</a>
                            @endcan
                            @can('eliminar hipotecario')
                            <form action="{{ route('hipotecario.destroy', $div) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar dividendo?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline">Eliminar</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-gray-500">No hay dividendos registrados con los filtros seleccionados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </form>

        <div class="mt-4">
            {{ $dividendos->links() }}
        </div>
    </div>
</x-app-layout>