<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Filtro Rápido por Servicio -->
        <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
            <div class="flex flex-wrap gap-1">
                <a href="{{ route('servicios.index') }}" class="px-3 py-1.5 rounded text-xs font-bold {{ !request('servicio') ? 'bg-[#1f4e78] text-white' : 'bg-white border' }}">Todos</a>
                @foreach($servicios as $srv)
                    <a href="{{ route('servicios.index', ['servicio' => $srv]) }}"
                       class="px-3 py-1.5 rounded text-xs font-bold {{ request('servicio') == $srv ? 'bg-[#1f4e78] text-white' : 'bg-white border hover:bg-gray-100' }}">
                        {{ $srv }}
                    </a>
                @endforeach
            </div>

            <div class="flex gap-2">
                @can('exportar pdf')
                <a href="{{ route('reportes.pdf', ['categoria' => request('servicio', 'Agua'), 'anio' => request('anio_pago'), 'mes' => request('mes_pago')]) }}"
                   class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-xs font-semibold">
                    PDF {{ request('servicio', 'Agua') }}
                </a>
                @endcan

                @can('crear servicios')
                <a href="{{ route('servicios.create', ['servicio' => request('servicio', 'Agua')]) }}"
                   class="bg-[#1f4e78] hover:bg-blue-900 text-white px-4 py-2 rounded text-xs font-semibold">
                    + Registrar Pago Servicio
                </a>
                @endcan
            </div>
        </div>

        <form method="GET" action="{{ route('servicios.index') }}" class="overflow-x-auto bg-white shadow border border-gray-400">
            <input type="hidden" name="servicio" value="{{ request('servicio') }}">
            <table class="min-w-full border-collapse text-xs">
                <thead>
                    <tr class="bg-[#2f5597] text-white">
                        <th class="border border-gray-400 px-2 py-2">Servicio</th>
                        <th class="border border-gray-400 px-2 py-2">N° Cliente / Boleta</th>
                        <th class="border border-gray-400 px-2 py-2">Fec. Venc</th>
                        <th class="border border-gray-400 px-2 py-2">Fec. Actual</th>
                        <th class="border border-gray-400 px-2 py-2">
                            Mes de Pago
                            <select name="mes_pago" onchange="this.form.submit()" class="block w-full mt-1 text-gray-900 text-xs py-0.5 rounded">
                                <option value="">Todos</option>
                                @foreach($meses as $m)
                                    <option value="{{ $m }}" {{ request('mes_pago') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">
                            Año de Pago
                            <select name="anio_pago" onchange="this.form.submit()" class="block w-full mt-1 text-gray-900 text-xs py-0.5 rounded">
                                <option value="">Todos</option>
                                @foreach($aniosDisponibles as $a)
                                    <option value="{{ $a }}" {{ request('anio_pago') == $a ? 'selected' : '' }}>{{ $a }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">Monto Pagado</th>
                        <th class="border border-gray-400 px-2 py-2">
                            Estado
                            <select name="estado" onchange="this.form.submit()" class="block w-full mt-1 text-gray-900 text-xs py-0.5 rounded">
                                <option value="">Todos</option>
                                <option value="Pagado" {{ request('estado') == 'Pagado' ? 'selected' : '' }}>Pagado</option>
                                <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            </select>
                        </th>
                        <th class="border border-gray-400 px-2 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pagos as $idx => $pago)
                    <tr class="{{ $idx % 2 === 0 ? 'bg-white' : 'bg-[#d9d9d9]' }}">
                        <td class="border border-gray-400 px-2 py-1 font-bold">{{ $pago->servicio }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $pago->numero_cliente ?? '-' }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $pago->fecha_vencimiento->format('d-m-Y') }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $pago->fecha_actual ? $pago->fecha_actual->format('d-m-Y') : '-' }}</td>
                        <td class="border border-gray-400 px-2 py-1">{{ $pago->mes_pago }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">{{ $pago->anio_pago }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-right font-semibold">$ {{ number_format($pago->monto_pagado, 0, ',', '.') }}</td>
                        <td class="border border-gray-400 px-2 py-1 text-center">
                            <span class="px-2 py-0.5 rounded font-semibold {{ $pago->estado === 'Pagado' ? 'bg-green-200 text-green-800' : 'bg-amber-200 text-amber-800' }}">
                                {{ $pago->estado }}
                            </span>
                        </td>
                        <td class="border border-gray-400 px-2 py-1 text-center">
                            <a href="{{ route('servicios.edit', $pago) }}" class="text-amber-700 hover:underline mr-1">Editar</a>
                            <form action="{{ route('servicios.destroy', $pago) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar registro?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-4 text-gray-500">Sin pagos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </form>
        <div class="mt-4">{{ $pagos->links() }}</div>
    </div>
</x-app-layout>