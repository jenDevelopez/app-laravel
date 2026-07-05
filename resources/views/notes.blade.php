<x-layout>
    <h1 class="text-2xl font-bold text-center">Mis notas</h1>
   
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach ($notes as $note)
        <div class="bg-white p-4 rounded-md shadow-md">
            <h2 class="text-lg font-bold">{{ $note['title'] }}</h2>
            <p class="text-gray-600">{{ $note['description'] }}</p>
        </div>
    @endforeach
    </div>
    <a href="/create" class="bg-blue-500 text-white px-4 py-2 rounded-full w-10 h-10 flex items-center justify-center fixed bottom-10 right-10 text-4xl font-bold">+</a>
    
    <div class="flex justify-center">
       <a href="/eliminar" class="bg-red-500 text-white px-4 py-2 rounded-md">Eliminar todas las notas</a>
    </div>
</x-layout>