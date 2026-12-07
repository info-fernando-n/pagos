<x-app-layout>
    <div class="py-6 max-w-3xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">
                Editar Dividendo N° {{ $hipotecario->numero_dividendo }} - Crédito Hipotecario
            </h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('hipotecario.update', $hipotecario) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700">N° Dividendo</label>
                    <input type="number" name="numero_dividendo"
                           value="{{ old('numero_dividendo', $hipotecario->numero_dividendo) }}"
                           required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">N° Crédito Hipotecario</label>
                    <input type="text" name="numero_credito"
                           value="{{ old('numero_credito', $hipotecario->numero_credito) }}"
                           required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fec. Vencimiento</label>
                    <input type="date" name="fecha_vencimiento"
                           value="{{ old('fecha_vencimiento', $hipotecario->fecha_vencimiento?->format('Y-m-d')) }}"
                           required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fec. Actual de Pago</label>
                    <input type="date" name="fecha_actual"
                           value="{{ old('fecha_actual', $hipotecario->fecha_actual?->format('Y-m-d')) }}"
                           class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Mes de Pago</label>
                    <select name="mes_pago" required class="mt-1 w-full rounded border-gray-300">
                        @foreach($meses as $m)
                            <option value="{{ $m }}" {{ old('mes_pago', $hipotecario->mes_pago) === $m ? 'selected' : '' }}>
                                {{ $m }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Año de Pago (2007 - 2035)</label>
                    <input type="number" name="anio_pago" min="2007" max="2035"
                           value="{{ old('anio_pago', $hipotecario->anio_pago) }}"
                           required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Total pagado por Año ($)</label>
                    <input type="number" name="monto_pagado" min="0"
                           value="{{ old('monto_pagado', $hipotecario->monto_pagado) }}"
                           required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Estado</label>
                    <select name="estado" required class="mt-1 w-full rounded border-gray-300">
                        <option value="Pagado" {{ old('estado', $hipotecario->estado) === 'Pagado' ? 'selected' : '' }}>Pagado</option>
                        <option value="Pendiente" {{ old('estado', $hipotecario->estado) === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex justify-end gap-2 mt-4">
                    <a href="{{ route('hipotecario.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-[#1f4e78] text-white rounded text-sm font-semibold">
                        Actualizar Dividendo
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
