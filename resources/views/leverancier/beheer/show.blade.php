<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">
                <h1 class="text-2xl font-normal mb-6">
                    <u>Leverancier Details</u>
                </h1>

                <dl class="border border-black text-base">
                    <div class="grid grid-cols-2 border-b border-black">
                        <dt class="border-r border-black p-2">Naam</dt>
                        <dd class="p-2">{{ $leverancier->Naam }}</dd>
                    </div>
                    <div class="grid grid-cols-2 border-b border-black">
                        <dt class="border-r border-black p-2">Contactpersoon</dt>
                        <dd class="p-2">{{ $leverancier->ContactPersoon }}</dd>
                    </div>
                    <div class="grid grid-cols-2 border-b border-black">
                        <dt class="border-r border-black p-2">Leveranciernummer</dt>
                        <dd class="p-2">{{ $leverancier->LeverancierNummer }}</dd>
                    </div>
                    <div class="grid grid-cols-2 border-b border-black">
                        <dt class="border-r border-black p-2">Mobiel</dt>
                        <dd class="p-2">{{ $leverancier->Mobiel }}</dd>
                    </div>
                    <div class="grid grid-cols-2 border-b border-black">
                        <dt class="border-r border-black p-2">Straatnaam</dt>
                        <dd class="p-2">{{ $leverancier->Straatnaam ?? '' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 border-b border-black">
                        <dt class="border-r border-black p-2">Huisnummer</dt>
                        <dd class="p-2">{{ $leverancier->Huisnummer ?? '' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 border-b border-black">
                        <dt class="border-r border-black p-2">Postcode</dt>
                        <dd class="p-2">{{ $leverancier->Postcode ?? '' }}</dd>
                    </div>
                    <div class="grid grid-cols-2">
                        <dt class="border-r border-black p-2">Stad</dt>
                        <dd class="p-2">{{ $leverancier->Stad ?? '' }}</dd>
                    </div>
                </dl>

                <div class="flex flex-wrap items-center justify-between gap-4 mt-6">
                    <a href="{{ route('leverancier.wijzigen.edit', $leverancier->Id) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded">
                        Wijzig
                    </a>
                    <x-nav-buttons :back="route('leverancier.wijzigen.index')" wrapper-class="flex gap-4" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
