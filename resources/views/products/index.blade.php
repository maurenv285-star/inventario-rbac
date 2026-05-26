<x-app-layout>

    <div class="min-h-screen bg-[#f8f6ff] py-10 px-6">

        <div class="max-w-6xl mx-auto">

            {{-- HEADER --}}
            <div class="flex justify-between items-center mb-8">

                <div>

                    <h1 class="text-4xl font-bold text-[#5b4b8a]">
                        Gestión de Productos
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Sistema de Inventario RBAC
                    </p>

                    <div class="mt-3 flex gap-3">

                        <span class="bg-white border border-[#e5ddff] shadow-sm px-4 py-2 rounded-full text-sm text-gray-700">
                            {{ auth()->user()->name }}
                        </span>

                        <span class="bg-[#d9cfff] text-[#5b4b8a] px-4 py-2 rounded-full text-sm shadow-sm">
                            {{ auth()->user()->roles->first()->name ?? 'Sin rol' }}
                        </span>

                    </div>

                </div>

                {{-- CREAR --}}
                @can('crear productos')
                    <a
                        href="{{ route('products.create') }}"
                        class="bg-[#cdbdff] hover:bg-[#b9a5ff] text-[#4b3f72] px-6 py-3 rounded-2xl shadow-sm transition"
                    >
                        Crear Producto
                    </a>
                @endcan

            </div>

            {{-- TABLA --}}
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-[#eee8ff]">

                <table class="w-full">

                    <thead class="bg-[#efe9ff] text-[#5b4b8a]">

                        <tr>

                            <th class="text-left p-5 font-semibold">Producto</th>
                            <th class="text-left p-5 font-semibold">Precio</th>
                            <th class="text-left p-5 font-semibold">Stock</th>
                            <th class="text-left p-5 font-semibold">Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr class="border-b border-[#f3efff] hover:bg-[#faf8ff] transition">

                                {{-- PRODUCTO --}}
                                <td class="p-5 text-gray-700 font-medium">
                                    {{ $product->name }}
                                </td>

                                {{-- PRECIO --}}
                                <td class="p-5 text-gray-600">
                                    Bs. {{ $product->price }}
                                </td>

                                {{-- STOCK --}}
                                <td class="p-5">
                                    <span class="bg-[#f4f1ff] text-[#6a5ca0] px-3 py-1 rounded-full text-sm">
                                        {{ $product->stock }}
                                    </span>
                                </td>

                                {{-- ACCIONES --}}
                                <td class="p-5 flex gap-2">

                                    {{-- EDITAR --}}
                                    @can('editar productos')
                                        <a
                                            href="{{ route('products.edit', $product->id) }}"
                                            class="bg-[#ffe8c7] hover:bg-[#ffd9a1] text-[#8a623f] px-4 py-2 rounded-xl transition"
                                        >
                                            Editar
                                        </a>
                                    @endcan

                                    {{-- ELIMINAR --}}
                                    @role('admin')
                                        <form
                                            action="{{ route('products.destroy', $product->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="bg-[#ffd6de] hover:bg-[#ffc1cc] text-[#8a4b58] px-4 py-2 rounded-xl transition"
                                            >
                                                Eliminar
                                            </button>
                                        </form>
                                    @endrole

                                    {{-- MOVIMIENTO (ALMACENISTA / SUPERVISOR / ADMIN) --}}
                                    @can('registrar movimiento')
                                        <a
                                            href="{{ route('movements.index') }}"
                                            class="bg-[#d8f5dc] hover:bg-[#c5efcb] text-[#4f7a57] px-4 py-2 rounded-xl transition"
                                        >
                                            Movimiento
                                        </a>
                                    @endcan

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center p-10 text-gray-400">
                                    No existen productos registrados.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>