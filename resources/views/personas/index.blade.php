<x-app-layout>
    <div class="max-w-6xl mx-auto py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Listado de Personas</h1>

            @auth
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('personas.create') }}"

                class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">

                Nueva Persona
            </a>
            @endif
            @endauth

        </div>

        @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow">
            {{ session('success') }}
        </div>
        @endif

        <div class="mt-6 overflow-x-auto">

            <table class="min-w-full border border-gray-200 bg-white shadow rounded-lg">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">ID</th>
                        <th class="px-4 py-2 border">Nombre</th>
                        <th class="px-4 py-2 border">Email</th>
                        <th class="px-4 py-2 border">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($personas as $persona)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $persona->id }}</td>
                        <td class="px-4 py-2 border">{{ $persona->nombre }}</td>
                        <td class="px-4 py-2 border">{{ $persona->email }}</td>
                        <td class="px-4 py-2 border flex space-x-2">
                            <a href="{{ route('personas.show',$persona) }}"

                                class="px-2 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">

                                Ver
                            </a>
                            @auth
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('personas.edit',$persona) }}"
                                class="px-2 py-1 bg-yellow-500 text-white roundedhover:bg-yellow-600 transition">
                                Editar
                            </a>
            
                            <form action="{{ route('personas.destroy',$persona) }}"

                                method="POST"

                                onsubmit="return confirm('¿Eliminar persona?')"

                                class="inline">

                                @csrf @method('DELETE')
                                <button class="px-2 py-1 bg-red-600 text-white roundedhover:bg-red-700 transition">
                                    Eliminar
                                </button>
                            </form>
                            @endif
                            @endauth
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>