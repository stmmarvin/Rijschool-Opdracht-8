<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">{{ $instructeur->volledige_naam }}</p>
                <h1 class="text-2xl font-semibold text-gray-900">Door instructeur gebruikte voertuigen</h1>
            </div>
            <a href="{{ route('instructeurs.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">
                Terug naar instructeurs
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-rijschool-flash />

            <div class="mb-6 space-y-1 text-lg font-medium text-gray-900">
                <div>Naam: {{ $instructeur->Voornaam }} {{ $instructeur->Tussenvoegsel }} {{ $instructeur->Achternaam }}</div>
                <div>Datum in dienst: {{ $instructeur->DatumInDienst->format('d-m-Y') }}</div>
                <div>Aantal sterren: {{ $instructeur->AantalSterren }}</div>
            </div>

            <div class="mb-8">
                <button type="button" class="border-2 border-gray-800 bg-white px-5 py-2 text-base font-medium text-gray-900 shadow-sm">
                    Toevoegen Voertuig
                </button>
            </div>

            <div class="overflow-hidden bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border-2 border-gray-800">
                        <thead>
                            <tr>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Type Voertuig</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Type</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Kenteken</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Bouwjaar</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Brandstof</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Rijbewijscategorie</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-center text-base font-semibold text-gray-900">Wijzigen</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-center text-base font-semibold text-gray-900">Verwijderen</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @forelse ($toewijzingen as $toewijzing)
                                <tr>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $toewijzing->voertuig->typeVoertuig->TypeVoertuig }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $toewijzing->voertuig->Type }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $toewijzing->voertuig->Kenteken }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $toewijzing->voertuig->Bouwjaar->format('d-m-Y') }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $toewijzing->voertuig->Brandstof }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $toewijzing->voertuig->typeVoertuig->Rijbewijscategorie }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-center">
                                        <span class="inline-flex h-10 w-10 items-center justify-center text-gray-700" title="Wijzigen">
                                            <svg aria-hidden="true" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.9 4.1 3 3L8.4 18.6 4 20l1.4-4.4L16.9 4.1Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.8 6.2 3 3" />
                                            </svg>
                                            <span class="sr-only">Wijzigen</span>
                                        </span>
                                    </td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-center">
                                        <form method="POST" action="{{ route('instructeurs.voertuigen.destroy', [$instructeur, $toewijzing]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Verwijderen"
                                                class="inline-flex h-10 w-10 items-center justify-center text-4xl font-bold leading-none text-red-600 hover:text-red-800"
                                            >
                                                &times;
                                                <span class="sr-only">Verwijderen</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="border-2 border-gray-800 px-4 py-6 text-center text-sm text-gray-600">
                                        Deze instructeur heeft geen actieve voertuigen.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-5">
                {{ $toewijzingen->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
