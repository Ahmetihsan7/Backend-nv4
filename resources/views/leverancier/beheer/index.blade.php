<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">
                <h1 class="text-2xl font-normal mb-6">
                    <u>Overzicht Leveranciers</u>
                </h1>

                <table class="w-full border-collapse border border-black text-left text-base">
                    <thead>
                        <tr>
                            <th class="border border-black p-2 font-normal">Naam</th>
                            <th class="border border-black p-2 font-normal">Contactpersoon</th>
                            <th class="border border-black p-2 font-normal">Leveranciernummer</th>
                            <th class="border border-black p-2 font-normal">Mobiel</th>
                            <th class="border border-black p-2 text-center font-normal">Leverancier Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leveranciers as $leverancier)
                            <tr>
                                <td class="border border-black p-2">{{ $leverancier->Naam }}</td>
                                <td class="border border-black p-2">{{ $leverancier->ContactPersoon }}</td>
                                <td class="border border-black p-2">{{ $leverancier->LeverancierNummer }}</td>
                                <td class="border border-black p-2">{{ $leverancier->Mobiel }}</td>
                                <td class="border border-black p-2 text-center">
                                    <a
                                        href="{{ route('leverancier.wijzigen.show', $leverancier->Id) }}"
                                        class="inline-flex items-center justify-center text-blue-600 hover:text-blue-800"
                                        title="Leverancier Details: {{ $leverancier->Naam }}"
                                    >
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 2.651 2.651M5.25 18.75l3.75-.75L19.513 7.487a1.875 1.875 0 0 0-2.651-2.651L6.349 15.349l-1.099 3.401Z" />
                                        </svg>
                                        <span class="sr-only">Leverancier Details: {{ $leverancier->Naam }}</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border border-black p-6 text-center">
                                    Er zijn geen leveranciers gevonden.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $leveranciers->links() }}
                </div>

                <x-nav-buttons :back="route('dashboard')" />
            </div>
        </div>
    </div>
</x-app-layout>
