<x-app-layout>
    <div class="py-6 max-w-4xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Editar Usuario y Permisos: {{ $usuario->name }}</h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('usuarios.update', $usuario) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                        <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nueva Contraseña (Opcional)</label>
                        <input type="password" name="password" class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Confirmar Nueva Contraseña</label>
                        <input type="password" name="password_confirmation" class="mt-1 w-full rounded border-gray-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rol del Usuario</label>
                    <select name="role" id="roleSelect" required class="w-full md:w-1/2 rounded border-gray-300">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', $userRole) === $role->name ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="p-3 bg-gray-50 border rounded-lg">
                    <span class="block text-xs font-bold text-gray-700 mb-2">Aplicar nivel rápido:</span>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="aplicarNivel('solo_ver')"
                                class="px-3 py-1.5 bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 rounded text-xs font-semibold">
                            Solo ver (Consultor)
                        </button>
                        <button type="button" onclick="aplicarNivel('ver_editar')"
                                class="px-3 py-1.5 bg-blue-100 hover:bg-blue-200 text-blue-900 border border-blue-300 rounded text-xs font-semibold">
                            Ver y editar (Operador)
                        </button>
                        <button type="button" onclick="aplicarNivel('control_total')"
                                class="px-3 py-1.5 bg-purple-100 hover:bg-purple-200 text-purple-900 border border-purple-300 rounded text-xs font-semibold">
                            Control total (Administrador)
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Permisos Efectivos</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 p-4 border rounded-lg bg-gray-50">
                        @php $marcados = old('permissions', $effectivePermissions); @endphp
                        @foreach($permissions as $permission)
                            <label class="flex items-center gap-2 text-sm text-gray-800 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                       class="perm-checkbox rounded border-gray-300 text-[#1f4e78]"
                                       {{ in_array($permission->name, $marcados) ? 'checked' : '' }}>
                                <span>{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('usuarios.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">Cancelar</a>
                    <button type="submit" class="px-4 py-2 bg-[#1f4e78] text-white rounded text-sm font-semibold">Actualizar Permisos</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const presets = {
            solo_ver: {
                role: 'Consultor',
                perms: ['ver dashboard', 'ver hipotecario', 'ver servicios', 'exportar pdf']
            },
            ver_editar: {
                role: 'Operador',
                perms: [
                    'ver dashboard',
                    'ver hipotecario', 'crear hipotecario', 'editar hipotecario',
                    'ver servicios', 'crear servicios', 'editar servicios',
                    'exportar pdf'
                ]
            },
            control_total: {
                role: 'Administrador',
                perms: @json($permissions->pluck('name'))
            }
        };

        function aplicarNivel(clave) {
            const cfg = presets[clave];
            if (!cfg) return;

            const roleSelect = document.getElementById('roleSelect');
            if ([...roleSelect.options].some(o => o.value === cfg.role)) {
                roleSelect.value = cfg.role;
            }

            document.querySelectorAll('.perm-checkbox').forEach(cb => {
                cb.checked = cfg.perms.includes(cb.value);
            });
        }
    </script>
</x-app-layout>
