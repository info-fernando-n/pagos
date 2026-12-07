<x-app-layout>
    <div class="py-6 max-w-3xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Registrar Boleta de Servicio Básico</h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('servicios.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Servicio</label>
                    <select name="servicio" required class="mt-1 w-full rounded border-gray-300">
                        @foreach($servicios as $srv)
                            <option value="{{ $srv }}" {{ old('servicio', $servicioPreseleccionado) === $srv ? 'selected' : '' }}>
                                {{ $srv === 'Telefonia Movil Claro' ? 'Telefonía Móvil Claro' : $srv }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Estado</label>
                    <select name="estado" required class="mt-1 w-full rounded border-gray-300">
                        <option value="Pagado" {{ old('estado', 'Pagado') === 'Pagado' ? 'selected' : '' }}>Pagado</option>
                        <option value="Pendiente" {{ old('estado') === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">N° Cliente (Opcional)</label>
                    <input type="text" name="numero_cliente" value="{{ old('numero_cliente') }}" class="mt-1 w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">N° Boleta (Opcional)</label>
                    <input type="text" name="numero_boleta" value="{{ old('numero_boleta') }}" class="mt-1 w-full rounded border-gray-300">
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
                            <option value="{{ $m }}" {{ old('mes_pago') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Año de Pago (2007 - 2035)</label>
                    <input type="number" name="anio_pago" min="2007" max="2035" value="{{ old('anio_pago', date('Y')) }}" required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Monto ($)</label>
                    <input type="number" name="monto_pagado" min="0" value="{{ old('monto_pagado') }}" required class="mt-1 w-full rounded border-gray-300">
                </div>

                <div class="md:col-span-2 flex justify-end gap-2 mt-4">
                    <a href="{{ route('servicios.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-[#1f4e78] text-white rounded text-sm font-semibold">Guardar Boleta</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
