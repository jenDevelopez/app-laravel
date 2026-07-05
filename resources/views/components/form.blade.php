@props(['action'])

<form action="{{ $action }}" method="POST" class="w-full max-w-lg mx-auto space-y-6">
    @csrf

    <!-- <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
            Título
        </label>
        <input
            type="text"
            id="title"
            name="title"
            placeholder="Ej: Comprar leche"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400
                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none
                   transition"
        >
    </div>-->

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
            Descripción
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Escribe los detalles de la nota..."
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400
                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none
                   transition resize-y"
        ></textarea>
    </div>

    <button
        type="submit"
        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white
               hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-300 focus:outline-none
               transition"
    >
        Crear nota
    </button>
</form> 