<x-app-layout>
    <div class="py-6 max-w-3xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6 space-y-5">
            <div class="flex flex-wrap justify-between items-center border-b pb-3 gap-2">
                <h2 class="text-lg font-bold text-gray-800">
                    Detalle del Dividendo N° {{ $hipotecario->numero_dividendo }}
                </h2>
                <div class="flex gap-2">
                    @can('editar hipotecario')
                    <a href="{{ route('hipotecario.edit', $hipotecario) }}"
                       class="px-3 py-1.5 bg-[#1f4e78] hover:bg-blue-900 text-white rounded text-xs font-semibold">
                        Editar
                    </a>
                    @endcan
                    <a href="{{ route('hipotecario.index') }}"
                       class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded text-xs font-semibold">
                        Volver al Historial
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">N° Dividendo</span>
                    <span class="font-bold text-gray-900">{{ $hipotecario->numero_dividendo }}</span>
                </div>

                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">N° Crédito Hipotecario</span>
                    <span class="font-bold text-gray-900">{{ $hipotecario->numero_credito }}</span>
                </div>

                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">Fec. Vencimiento</span>
                    <span class="font-semibold text-gray-900">{{ $hipotecario->fecha_vencimiento->format('d-m-Y') }}</span>
                </div>

                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">Fec. Actual de Pago</span>
                    <span class="font-semibold text-gray-900">
                        {{ $hipotecario->fecha_actual ? $hipotecario->fecha_actual->format('d-m-Y') : '-' }}
                    </span>
                </div>

                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">Mes de Pago</span>
                    <span class="font-semibold text-gray-900">{{ $hipotecario->mes_pago }}</span>
                </div>

                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">Año de Pago</span>
                    <span class="font-semibold text-gray-900">{{ $hipotecario->anio_pago }}</span>
                </div>

                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">Total pagado por Año</span>
                    <span class="font-extrabold text-gray-900">$ {{ number_format($hipotecario->monto_pagado, 0, ',', '.') }}</span>
                </div>

                <div class="p-3 bg-gray-50 rounded border">
                    <span class="text-xs text-gray-500 block">Estado</span>
                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded text-xs font-bold {{ $hipotecario->estado === 'Pagado' ? 'bg-green-200 text-green-800' : 'bg-amber-200 text-amber-800' }}">
                        {{ $hipotecario->estado }}
                    </span>
                </div>
            </div>

            @can('eliminar hipotecario')
            <div class="pt-4 border-t flex justify-end">
                <form action="{{ route('hipotecario.destroy', $hipotecario) }}" method="POST"
                      onsubmit="return confirm('¿Seguro que deseas eliminar el dividendo N° {{ $hipotecario->numero_dividendo }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded text-xs font-semibold">
                        Eliminar Dividendo
                    </button>
                </form>
            </div>
            @endcan
        </div>
    </div>
</x-app-layout>
