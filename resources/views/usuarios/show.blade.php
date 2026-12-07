<x-app-layout>
    <div class="py-6 max-w-3xl mx-auto px-4">
        <div class="bg-white shadow rounded-lg p-6 space-y-4">
            <div class="flex justify-between items-center border-b pb-3">
                <h2 class="text-lg font-bold text-gray-800">Detalle de Usuario</h2>
                <a href="{{ route('usuarios.edit', $usuario) }}" class="px-3 py-1.5 bg-[#1f4e78] text-white rounded text-xs font-semibold">
                    Editar / Permisos
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-500 block text-xs">Nombre</span>
                    <span class="font-semibold text-gray-900">{{ $usuario->name }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs">Correo</span>
                    <span class="font-semibold text-gray-900">{{ $usuario->email }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs">Rol Asignado</span>
                    <span class="font-semibold text-gray-900">{{ $usuario->roles->first()?->name ?? 'Sin rol' }}</span>
                </div>
            </div>

            <div>
                <span class="text-gray-500 block text-xs mb-2">Permisos Habilitados</span>
                <div class="flex flex-wrap gap-1.5">
                    @forelse($allPermissions as $perm)
                        <span class="px-2.5 py-1 bg-blue-100 text-blue-900 rounded text-xs font-medium">{{ $perm }}</span>
                    @empty
                        <span class="text-gray-400 text-xs italic">Ningún permiso asignado.</span>
                    @endforelse
                </div>
            </div>

            <div class="pt-3 border-t">
                <a href="{{ route('usuarios.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">Volver al listado</a>
            </div>
        </div>
    </div>
</x-app-layout>
