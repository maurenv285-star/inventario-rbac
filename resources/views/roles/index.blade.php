<x-app-layout>

    <div class="min-h-screen bg-[#f8f6ff] py-10 px-6">

        <div class="max-w-5xl mx-auto">

            {{-- HEADER --}}
            <div class="flex justify-between items-center mb-8">

                <h1 class="text-3xl font-bold text-[#5b4b8a]">
                    Gestión de Roles
                </h1>

                @can('gestionar roles')
                    <a href="{{ route('roles.create') }}"
                       class="bg-[#cdbdff] hover:bg-[#b9a5ff] text-[#4b3f72] px-5 py-2 rounded-2xl transition">
                        Crear Rol
                    </a>
                @endcan

            </div>

            {{-- TABLE --}}
            <div class="bg-white shadow-sm rounded-3xl border border-[#eee8ff] overflow-hidden">

                <table class="w-full">

                    <thead class="bg-[#efe9ff] text-[#5b4b8a]">
                        <tr>
                            <th class="text-left p-4">Rol</th>
                            <th class="text-left p-4">Guard</th>
                            <th class="text-left p-4">Permisos</th>
                            <th class="text-left p-4">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($roles as $role)

                            <tr class="border-b border-[#f3efff] hover:bg-[#faf8ff] transition">

                                {{-- ROL --}}
                                <td class="p-4 font-medium text-gray-700">
                                    {{ $role->name }}
                                </td>

                                {{-- GUARD --}}
                                <td class="p-4 text-gray-500">
                                    {{ $role->guard_name }}
                                </td>

                                {{-- PERMISOS --}}
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-2">

                                        @foreach($role->permissions as $permission)
                                            <span class="bg-[#f4f1ff] text-[#6a5ca0] px-2 py-1 rounded-full text-xs">
                                                {{ $permission->name }}
                                            </span>
                                        @endforeach

                                    </div>
                                </td>

                                {{-- ACCIONES --}}
                                <td class="p-4 flex gap-2">

                                    @can('gestionar roles')

                                        <a href="{{ route('roles.edit', $role->id) }}"
                                           class="bg-[#ffe8c7] hover:bg-[#ffd9a1] text-[#8a623f] px-3 py-1 rounded-xl text-sm">
                                            Editar
                                        </a>

                                        @if($role->name !== 'admin')

                                            <form action="{{ route('roles.destroy', $role->id) }}"
                                                  method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button class="bg-[#ffd6de] hover:bg-[#ffc1cc] text-[#8a4b58] px-3 py-1 rounded-xl text-sm">
                                                    Eliminar
                                                </button>

                                            </form>

                                        @endif

                                    @endcan

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>