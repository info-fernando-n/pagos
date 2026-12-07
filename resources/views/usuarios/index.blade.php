<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Administración de Usuarios, Roles y Permisos</h2>
                <p class="text-xs text-gray-500">Configura accesos de Solo ver, Ver y editar o Control total por usuario.</p>
            </div>
            <a href="{{ route('usuarios.create') }}"
               class="bg-[#1f4e78] hover:bg-blue-900 text-white px-4 py-2 rounded text-sm font-semibold">
                + Nuevo Usuario
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-2 rounded mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white shadow border border-gray-300 rounded-lg">
            <table class="min-w-full border-collapse text-xs">
                <thead>
                    <tr class="bg-[#2f5597] text-white">
                        <th class="border border-gray-400 px-3 py-2 text-left">Nombre</th>
                        <th class="border border-gray-400 px-3 py-2 text-left">Correo</th>
                        <th class="border border-gray-400 px-3 py-2 text-center">Nivel / Rol</th>
                        <th class="border border-gray-400 px-3 py-2 text-left">Permisos Activos</th>
                        <th class="border border-gray-400 px-3 py-2 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        @php
                            $rolNombre = $user->roles->first()?->name ?? 'Sin rol';
                            $nivelTexto = match($rolNombre) {
                                'Administrador' => 'Control total',
                                'Operador' => 'Ver y editar',
                                'Consultor' => 'Solo ver',
                                default => $rolNombre,
                            };
                            $badgeClase = match($rolNombre) {
                                'Administrador' => 'bg-purple-100 text-purple-800 border-purple-300',
                                'Operador' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'Consultor' => 'bg-amber-100 text-amber-800 border-amber-300',
                                default => 'bg-gray-100 text-gray-800 border-gray-300',
                            };
                            $permisosEfectivos = $user->getAllPermissions()->pluck('name');
                        @endphp
                        <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-blue-50/50">
                            <td class="border border-gray-300 px-3 py-2 font-semibold text-gray-900">{{ $user->name }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-gray-700">{{ $user->email }}</td>
                            <td class="border border-gray-300 px-3 py-2 text-center">
                                <span class="px-2.5 py-1 rounded-full border font-semibold {{ $badgeClase }}">
                                    {{ $rolNombre }} ({{ $nivelTexto }})
                                </span>
                            </td>
                            <td class="border border-gray-300 px-3 py-2">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($permisosEfectivos as $perm)
                                        <span class="px-2 py-0.5 bg-gray-200 text-gray-800 rounded text-[11px]">{{ $perm }}</span>
                                    @empty
                                        <span class="text-gray-400 italic">Sin permisos asignados</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="border border-gray-300 px-3 py-2 text-center whitespace-nowrap">
                                <a href="{{ route('usuarios.show', $user) }}" class="text-blue-700 hover:underline mr-2">Ver</a>
                                <a href="{{ route('usuarios.edit', $user) }}" class="text-amber-700 font-semibold hover:underline mr-2">Editar / Permisos</a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('usuarios.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este usuario?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-700 hover:underline">Eliminar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">No hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
