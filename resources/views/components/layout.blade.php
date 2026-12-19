@props(['title', 'wide' => false, 'showHeader' => true])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-gray-900">

    {{-- Navbar --}}
   <x-navbar />

    @if ($showHeader)
        <x-header :title="$title" />
    @endif
  
    <main class="mx-auto w-full {{ $wide ? 'max-w-screen-2xl' : 'max-w-[1070px] px-4' }} py-6">
        {{ $slot }}
    </main>

</body>

</html>