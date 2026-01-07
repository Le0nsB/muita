<?php
    $api_url = "https://deskplan.lv/muita/app.json";
    $data = @file_get_contents($api_url);
    $muta_data = json_decode($data, true);
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Muita</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-blue-50">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-center mb-4">Welcome to Muita</h1>
            <p class="text-blue-900 text-center mb-6">Customs Management System</p>
            <div class="space-y-4">
                <a href="{{ route('login') }}" class="block w-full bg-blue-900 hover:bg-blue-800 text-white  py-2 px-4 rounded text-center">Login</a>
                <a href="{{ route('register') }}" class="block w-full bg-blue-900 hover:bg-blue-800 text-white  py-2 px-4 rounded text-center">Register</a>
            </div>
        </div>
    </div>
</body>
</html>