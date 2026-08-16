<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'GreatDoc Clinic') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-clinic-bg">
    <div class="min-h-screen flex flex-col items-center justify-center px-6 py-10">

        <a href="{{ route('home') }}" class="mb-6 text-2xl font-heading font-bold text-clinic-heading">
            GreatDoc<span class="text-clinic-accent">Clinic</span>
        </a>

        <div class="w-full max-w-md clinic-card p-8">
            {{ $slot }}
        </div>

        <a href="{{ route('home') }}" class="mt-6 text-sm text-clinic-text hover:text-clinic-accent">← Back to
            homepage</a>
    </div>
</body>

</html>
