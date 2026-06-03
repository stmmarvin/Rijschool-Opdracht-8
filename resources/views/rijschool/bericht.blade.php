<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-700">Autorijschool De Komeet</p>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $titel }}</h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-md border border-green-300 bg-green-50 px-6 py-5 text-center shadow-sm">
                <p class="text-lg font-semibold text-green-900">{{ $bericht }}</p>
                <p class="mt-2 text-sm text-green-800">
                    U wordt na 3 seconden doorgestuurd naar {{ $redirectTekst }}.
                </p>
            </div>

            <div class="mt-5 text-center">
                <a href="{{ $redirectUrl }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">
                    Direct doorgaan
                </a>
            </div>
        </div>
    </div>

    <script>
        window.setTimeout(() => {
            window.location.href = @json($redirectUrl);
        }, 3000);
    </script>
</x-app-layout>
