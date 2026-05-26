<x-app-layout>

    <div class="min-h-screen bg-[#f8f6ff] py-10 px-6">

        <div class="max-w-6xl mx-auto">

            {{-- HEADER --}}
            <h1 class="text-4xl font-bold text-[#5b4b8a] mb-6">
                Movimientos
            </h1>

            {{-- FORMULARIO --}}
            <div class="bg-white p-6 rounded-3xl shadow-sm mb-8 border border-[#eee8ff]">

                <form action="{{ route('movements.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    @csrf

                    <select name="product_id" class="border p-3 rounded-xl">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="type" class="border p-3 rounded-xl">
                        <option value="entrada">Entrada</option>
                        <option value="salida">Salida</option>
                    </select>

                    <input type="number" name="quantity" placeholder="Cantidad"
                        class="border p-3 rounded-xl">

                    <button class="bg-[#cdbdff] text-[#4b3f72] rounded-xl px-4 py-2">
                        Registrar
                    </button>

                </form>

            </div>

            {{-- TABLA --}}
            <div class="bg-white rounded-3xl shadow-sm border border-[#eee8ff] overflow-hidden">

                <table class="w-full">

                    <thead class="bg-[#efe9ff] text-[#5b4b8a]">
                        <tr>
                            <th class="p-4">Producto</th>
                            <th class="p-4">Tipo</th>
                            <th class="p-4">Cantidad</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($movements as $movement)

                            <tr class="border-b hover:bg-[#faf8ff]">

                                <td class="p-4">
                                    {{ $movement->product->name }}
                                </td>

                                <td class="p-4">
                                    {{ $movement->type }}
                                </td>

                                <td class="p-4">
                                    {{ $movement->quantity }}
                                </td>

                                <td class="p-4">
                                    {{ $movement->status }}
                                </td>

                                <td class="p-4 flex gap-2">

                                    @can('aprobar movimiento')
                                        <form method="POST" action="{{ route('movements.approve', $movement->id) }}">
                                            @csrf
                                            <button class="bg-green-200 px-3 py-1 rounded-xl">
                                                Aprobar
                                            </button>
                                        </form>
                                    @endcan

                                    @can('confirmar entrega')
                                        <form method="POST" action="{{ route('movements.confirm', $movement->id) }}">
                                            @csrf
                                            <button class="bg-blue-200 px-3 py-1 rounded-xl">
                                                Confirmar
                                            </button>
                                        </form>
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