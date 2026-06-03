<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Autorijschool De Komeet</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 text-gray-900">
        <main class="min-h-screen">
            <section class="bg-white border-b border-gray-200">
                <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-10 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between gap-4">
                        <h1 class="text-3xl font-semibold tracking-normal text-gray-950">Autorijschool De Komeet</h1>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">Log in</a>
                        @endif
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <a href="{{ route('instructeurs.index') }}" class="rounded-md border border-gray-200 bg-gray-50 p-5 transition hover:border-blue-300 hover:bg-blue-50">
                            <p class="text-sm font-semibold text-blue-700">Feature 2</p>
                            <h2 class="mt-1 text-xl font-semibold text-gray-950">Instructeurs in dienst</h2>
                            <p class="mt-2 text-sm text-gray-600">Open het overzicht van alle instructeurs die in dienst zijn.</p>
                        </a>

                        <a href="{{ route('voertuigen.index') }}" class="rounded-md border border-gray-200 bg-gray-50 p-5 transition hover:border-blue-300 hover:bg-blue-50">
                            <p class="text-sm font-semibold text-blue-700">Voertuigbeheer</p>
                            <h2 class="mt-1 text-xl font-semibold text-gray-950">Alle voertuigen</h2>
                            <p class="mt-2 text-sm text-gray-600">Bekijk alle voertuigen, toegewezen en niet toegewezen aan een instructeur.</p>
                        </a>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
