<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? "Muita CRM" }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="bg-gray-100 text-gray-900">
    <x-navigation></x-navigation>

    {{ $slot }}
</body>
</html>
