<x-app-layout>
    <div class="py-6 max-w-3xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Registrar Nuevo Dividendo Hipotecario</h2>

            <form action="{{ route('hipotecario.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">N° Dividendo</label>
                    <input type="number" name="numero_dividendo" value="{{ old('numero_dividendo', $siguienteDividendo) }}" required class="mt-1 w-full rounded border-gray-300">
                    @error('numero_dividendo') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">N° Crédito Hipotecario</label>
                    <input type="text" name="numero_credito" value="{{ old('numero_credito', '137769480') }}" required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fec. Vencimiento</label>
                    <input type="date" name="fecha_vencimiento" value="{{ old('fecha_vencimiento') }}" required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fec. Actual de Pago</label>
                    <input type="date" name="fecha_actual" value="{{ old('fecha_actual') }}" class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Mes de Pago</label>
                    <select name="mes_pago" required class="mt-1 w-full rounded border-gray-300">
                        @foreach($meses as $m)
                            <option value="{{ $m }}" {{ old('mes_pago') == $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Año de Pago (2007 - 2035)</label>
                    <input type="number" name="anio_pago" min="2007" max="2035" value="{{ old('anio_pago', date('Y')) }}" required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Monto Pagado ($)</label>
                    <input type="number" name="monto_pagado" value="{{ old('monto_pagado') }}" required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Estado</label>
                    <select name="estado" required class="mt-1 w-full rounded border-gray-300">
                        <option value="Pagado">Pagado</option>
                        <option value="Pendiente">Pendiente</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex justify-end gap-2 mt-4">
                    <a href="{{ route('hipotecario.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-[#1f4e78] text-white rounded text-sm font-semibold">Guardar Dividendo</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>