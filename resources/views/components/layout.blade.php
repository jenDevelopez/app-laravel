<!--Props son variables que se pasan a un componente en este caso el title es por defecto Laravel app, si no se le pasa se usa el valor por defecto -->

@props(['title' => 'Laravel notes app'])


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
 
    <main>
        {{ $slot }}
    </main>
    
    
</body>
</html>
