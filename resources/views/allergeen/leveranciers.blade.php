<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">
                <h1 class="text-2xl font-normal mb-6"><u>Overzicht Leveranciergegevens</u></h1>
                <p class="mb-4">{{ $product->Naam }}</p>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-black text-left text-base">
                        <thead>
                            <tr>
                                <th class="border border-black p-2 font-normal">Naam Leverancier</th>
                                <th class="border border-black p-2 font-normal">Contactpersoon</th>
                                <th class="border border-black p-2 font-normal">Mobiel</th>
                                <th class="border border-black p-2 font-normal">Stad</th>
                                <th class="border border-black p-2 font-normal">Straat</th>
                                <th class="border border-black p-2 font-normal">Huisnummer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leveranciers as $leverancier)
                                <tr>
                                    <td class="border border-black p-2">{{ $leverancier->Naam }}</td>
                                    <td class="border border-black p-2">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="border border-black p-2">{{ $leverancier->Mobiel }}</td>
                                    @if ($leverancier->Stad === null && $leverancier->Straatnaam === null && $leverancier->Huisnummer === null)
                                        <td colspan="3" class="border border-black p-2">Er zijn geen adresgegevens bekend</td>
                                    @else
                                        <td class="border border-black p-2">{{ $leverancier->Stad ?? 'Onbekend' }}</td>
                                        <td class="border border-black p-2">{{ $leverancier->Straatnaam ?? 'Onbekend' }}</td>
                                        <td class="border border-black p-2">{{ $leverancier->Huisnummer ?? 'Onbekend' }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td colspan="6" class="border border-black p-6 text-center">Er zijn geen leveranciers bekend voor dit product.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $leveranciers->links('allergeen.pagination') }}
                <div class="flex gap-4 mt-6">
                    <a href="{{ $terug }}" class="inline-flex items-center justify-center border border-black bg-white px-4 py-2 font-medium text-black hover:bg-gray-100">Terug</a>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center border border-black bg-white px-4 py-2 font-medium text-black hover:bg-gray-100">Home</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
