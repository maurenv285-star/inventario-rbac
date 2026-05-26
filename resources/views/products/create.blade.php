<x-app-layout>

    <div class="max-w-2xl mx-auto py-10">

        <h1 class="text-2xl font-bold mb-6">
            Crear Producto
        </h1>

        <form action="{{ route('products.store') }}" method="POST">

            @csrf

            <div class="mb-4">

                <label class="block mb-2">
                    Nombre
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border rounded p-2"
                >

            </div>

            <div class="mb-4">

                <label class="block mb-2">
                    Precio
                </label>

                <input
                    type="number"
                    name="price"
                    class="w-full border rounded p-2"
                >

            </div>

            <div class="mb-4">

                <label class="block mb-2">
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    class="w-full border rounded p-2"
                >

            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">

                Guardar

            </button>

        </form>

    </div>

</x-app-layout>