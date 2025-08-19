<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Detalle Persona</h1>

        <div class="bg-white shadow rounded-lg p-6">
            <p><strong>Nombre:</strong> {{ $persona->nombre }}</p>
            <p><strong>Email:</strong> {{ $persona->email }}</p>
        </div>

        <a href="{{ route('personas.index') }}" class="mt-4 inline-block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Volver</a>

    </div>
</x-app-layout>