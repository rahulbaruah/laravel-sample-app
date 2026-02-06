<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @routes
    @vite('resources/Admin/js/admin_main.js')
    @inertiaHead
</head>

<body class="font-sans antialiased" data-theme="hamlindigo">
    <div class="h-full overflow-hidden contents">
        @inertia
    </div>
</body>

</html>
