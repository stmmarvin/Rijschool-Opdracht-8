<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700">Autorijschool De Komeet</p>
                <h1 class="text-2xl font-semibold text-gray-900">Alle voertuigen</h1>
            </div>
            <a href="{{ route('instructeurs.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">
                Instructeurs in dienst
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-rijschool-flash />

            <div class="mb-4 text-sm font-medium text-gray-700">
                Aantal voertuigen: {{ $voertuigen->total() }}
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
                                <th class="border-2 border-gray-800 px-3 py-3 text-left text-base font-semibold text-gray-900">Instructeur naam</th>
                                <th class="border-2 border-gray-800 px-3 py-3 text-center text-base font-semibold text-gray-900">Verwijderen</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach ($voertuigen as $voertuig)
                                @php($toewijzing = $voertuig->actieveToewijzing)
                                <tr>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $voertuig->typeVoertuig->TypeVoertuig }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $voertuig->Type }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $voertuig->Kenteken }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $voertuig->Bouwjaar->format('d-m-Y') }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $voertuig->Brandstof }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">{{ $voertuig->typeVoertuig->Rijbewijscategorie }}</td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-sm text-gray-900">
                                        {{ $toewijzing?->instructeur?->volledige_naam }}
                                    </td>
                                    <td class="border-2 border-gray-800 px-3 py-3 text-center">
                                        <form method="POST" action="{{ route('voertuigen.destroy', $voertuig) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Verwijderen"
                                                class="inline-flex h-10 w-10 items-center justify-center text-4xl font-bold leading-none text-red-600 hover:text-red-800"
                                            >
                                                <span aria-hidden="true">&times;</span>
                                                <span class="sr-only">Verwijderen</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-5">
                {{ $voertuigen->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
