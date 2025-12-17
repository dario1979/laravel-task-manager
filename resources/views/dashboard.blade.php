<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- FORMULARIO --}}
            <div class="bg-white p-6 rounded shadow mb-6">
                <form method="POST" action="/tasks">
                    @csrf

                    <div class="mb-4">
                        <label class="block">Título</label>
                        <input type="text" name="title" class="border rounded w-full">
                    </div>

                    <div class="mb-4">
                        <label class="block">Descripción</label>
                        <textarea name="description" class="border rounded w-full"></textarea>
                    </div>

                    <button class="bg-blue-500 text-white px-4 py-2 rounded">
                        Crear tarea
                    </button>
                </form>
                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-2 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- ERRORES --}}
                @if ($errors->any())
                    <ul class="mt-4 text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- LISTADO --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-bold mb-4">Mis tareas</h3>

                @if ($tasks->isNotEmpty())

                    <ul>
                        @foreach ($tasks as $task)
                            <li class="border-b py-2 flex justify-between">
                                <span>
                                    <strong>{{ $task->title }}</strong>
                                    <span
                                        class="text-sm {{ $task->status === 'done' ? 'text-green-600' : 'text-gray-500' }}">
                                        ({{ $task->status }})
                                    </span>

                                </span>

                                {{-- BOTÓN DONE --}}
                                @if ($task->status !== 'done')
                                    <form method="POST" action="/tasks/{{ $task->id }}/status">
                                        @csrf
                                        <input type="hidden" name="status" value="done">
                                        <button class="text-green-600">✔</button>
                                    </form>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>No tenés tareas todavía.</p>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
