<x-app-layout>

    <div class="min-h-screen bg-[#f8f6ff] py-10 px-6">

        <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-[#eee8ff]">

            <h1 class="text-3xl font-bold text-[#5b4b8a] mb-6">
                Editar Rol
            </h1>

            <form method="POST" action="{{ route('roles.update', $role->id) }}" class="space-y-5">

                @csrf
                @method('PUT')

                {{-- NOMBRE --}}
                <div>
                    <label class="block text-gray-600 mb-2">Nombre del rol</label>
                    <input type="text" name="name"
                        value="{{ $role->name }}"
                        class="w-full border border-[#ddd6ff] rounded-xl p-3">
                </div>

                {{-- PERMISOS --}}
                <div>
                    <label class="block text-gray-600 mb-2">Permisos</label>

                    <div class="grid grid-cols-2 gap-2">

                        @foreach(\Spatie\Permission\Models\Permission::where('guard_name','web')->get() as $permission)

                            <label class="flex items-center gap-2">

                                <input type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->name }}"
                                    {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>

                                {{ $permission->name }}

                            </label>

                        @endforeach

                    </div>

                </div>

                <button class="bg-[#cdbdff] px-6 py-3 rounded-2xl text-[#4b3f72]">
                    Actualizar Rol
                </button>

            </form>

        </div>

    </div>

</x-app-layout>
