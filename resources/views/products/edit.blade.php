<x-app-layout>

    <div class="min-h-screen bg-[#f8f6ff] py-10 px-6">

        <div class="max-w-2xl mx-auto">

            <div class="bg-white rounded-3xl shadow-sm border border-[#eee8ff] p-8">

                <h1 class="text-3xl font-bold text-[#5b4b8a] mb-2">

                    Editar Producto

                </h1>

                <p class="text-gray-500 mb-8">

                    Modifica la información del producto.

                </p>

                <form
                    action="{{ route('products.update', $product->id) }}"
                    method="POST"
                    class="space-y-6"
                >

                    @csrf
                    @method('PUT')

                    {{-- NOMBRE --}}
                    <div>

                        <label class="block text-gray-600 mb-2">

                            Nombre

                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ $product->name }}"
                            class="w-full border border-[#ddd6ff] rounded-2xl p-4 focus:outline-none focus:ring-2 focus:ring-[#cdbdff]"
                        >

                    </div>

                    {{-- PRECIO --}}
                    <div>

                        <label class="block text-gray-600 mb-2">

                            Precio

                        </label>

                        <input
                            type="number"
                            name="price"
                            value="{{ $product->price }}"
                            class="w-full border border-[#ddd6ff] rounded-2xl p-4 focus:outline-none focus:ring-2 focus:ring-[#cdbdff]"
                        >

                    </div>

                    {{-- STOCK --}}
                    <div>

                        <label class="block text-gray-600 mb-2">

                            Stock

                        </label>

                        <input
                            type="number"
                            name="stock"
                            value="{{ $product->stock }}"
                            class="w-full border border-[#ddd6ff] rounded-2xl p-4 focus:outline-none focus:ring-2 focus:ring-[#cdbdff]"
                        >

                    </div>

                    {{-- BOTÓN --}}
                    <div class="pt-4">

                        <button
                            class="bg-[#cdbdff] hover:bg-[#b9a5ff] text-[#4b3f72] px-6 py-3 rounded-2xl shadow-sm transition"
                        >

                            Actualizar Producto

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>