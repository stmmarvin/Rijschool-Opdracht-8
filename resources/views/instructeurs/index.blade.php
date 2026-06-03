<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">Autorijschool De Komeet</p>
                <h1 class="text-2xl font-semibold text-gray-900">Instructeurs in dienst</h1>
            </div>
            <a href="{{ route('voertuigen.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">
                Alle voertuigen
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-rijschool-flash />

            <div class="mb-4 text-sm font-medium text-gray-700">
                Aantal instructeurs: {{ $instructeurs->total() }}
            </div>

            <div class="overflow-hidden bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border-2 border-gray-800">
                        <thead>
                            <tr>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Voornaam</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Tussenvoegsel</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Achternaam</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Mobiel</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Datum in dienst</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Aantal sterren</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-center text-base font-semibold text-gray-900">Voertuigen</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach ($instructeurs as $instructeur)
                                <tr>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $instructeur->Voornaam }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $instructeur->Tussenvoegsel }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $instructeur->Achternaam }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $instructeur->Mobiel }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $instructeur->DatumInDienst->format('d-m-Y') }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $instructeur->sterren }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-center">
                                        <a
                                            href="{{ route('instructeurs.voertuigen', $instructeur) }}"
                                            title="Bekijk voertuigen"
                                            class="inline-flex h-10 w-10 items-center justify-center text-gray-900 hover:text-blue-700"
                                        >
                                            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16h16M6 16l1.5-5h9L20 16M7 16v2m10-2v2M8 11l2-4h5l2 4" />
                                            </svg>
                                            <span class="sr-only">Bekijk voertuigen</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-5">
                {{ $instructeurs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
