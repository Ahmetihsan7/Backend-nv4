<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">
                <h1 class="text-2xl font-normal mb-6"><u>Overzicht Allergenen</u></h1>
                <form method="GET" action="{{ route('allergenen.index') }}" class="flex flex-wrap items-center gap-4 mb-6">
                    <label for="allergeen">Allergeen:</label>
                    <select id="allergeen" name="allergeen">
                        <option value="">Alle allergenen</option>
                        @foreach ($allergenen as $allergeen)
                            <option value="{{ $allergeen->Id }}" @selected($allergeenId === (int) $allergeen->Id)>{{ $allergeen->Naam }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="border border-black bg-white px-4 py-2 hover:bg-gray-100">Maak selectie</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-black text-left text-base">
                        <thead>
                            <tr>
                                <th class="border border-black p-2 font-normal">Naam Product</th>
                                <th class="border border-black p-2 font-normal">Naam Allergeen</th>
                                <th class="border border-black p-2 font-normal">Omschrijving</th>
                                <th class="border border-black p-2 font-normal">Aantal Aanwezig</th>
                                <th class="border border-black p-2 font-normal">Info</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producten as $product)
                                <tr>
                                    <td class="border border-black p-2">{{ $product->ProductNaam }}</td>
                                    <td class="border border-black p-2">{{ $product->AllergeenNaam }}</td>
                                    <td class="border border-black p-2">{{ $product->Omschrijving }}</td>
                                    <td class="border border-black p-2">{{ $product->AantalAanwezig ?? 'Onbekend' }}</td>
                                    <td class="border border-black p-2 text-center">
                                        <a class="text-blue-600 hover:text-blue-800" href="{{ route('allergenen.leveranciers', ['productId' => $product->ProductId, 'allergeen' => $allergeenId, 'overzicht_page' => $producten->currentPage()]) }}" aria-label="Leveranciers van {{ $product->ProductNaam }}">?</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="border border-black p-6 text-center">Er zijn geen producten met allergenen gevonden.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $producten->links('allergeen.pagination') }}
                <x-nav-buttons :back="route('dashboard')" />
            </div>
        </div>
    </div>
</x-app-layout>
