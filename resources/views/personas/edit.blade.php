<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Editar Persona</h1>

        <form action="{{ route('personas.update',$persona) }}" method="POST"
            class="bg-white shadow rounded-lg p-6">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block font-medium">Nombre</label>
                <input type="text" name="nombre" value="{{ $persona->nombre }}"

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200" required>

                @error('nombre') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ $persona->email }}"

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200" required>
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="flex space-x-2">

                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Actualizar</button>

                <a href="{{ route('personas.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Cancelar</a>

            </div>
        </form>
    </div>
</x-app-layout>