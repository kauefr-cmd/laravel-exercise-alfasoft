@props(['title' => 'Contacts'])

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{ $title }}</title>
</head>
<body class="bg-blue-200 p-6">
    {{ $slot }}
</body>
</html>
