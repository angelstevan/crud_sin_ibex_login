<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Crear Persona</h1>

        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <strong>Errores encontrados:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('personas.store') }}" class="bg-white p-6 rounded-lg shadow-md">
            @csrf

            <div class="mb-4">
                <label for="nombre" class="block font-medium">Nombre</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}"

                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block font-medium">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300" required>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('personas.index') }}"

                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">

                    Cancelar
                </a>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">

                    Guardar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>