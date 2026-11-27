<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-md">
                <h1 class="text-2xl font-normal mb-6">
                    <u>Wijzig Leveranciergegevens</u>
                </h1>

                <form method="POST" action="{{ route('leverancier.wijzigen.update', $leverancier->Id) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @foreach ([
                        'Naam' => 'Naam',
                        'ContactPersoon' => 'Contactpersoon',
                        'LeverancierNummer' => 'Leveranciernummer',
                        'Mobiel' => 'Mobiel',
                        'Straatnaam' => 'Straatnaam',
                        'Huisnummer' => 'Huisnummer',
                        'Postcode' => 'Postcode',
                        'Stad' => 'Stad',
                    ] as $field => $label)
                        <div class="grid gap-2 sm:grid-cols-2 sm:items-center">
                            <label for="{{ $field }}" class="text-base text-gray-900">{{ $label }}</label>
                            <div>
                                <input
                                    id="{{ $field }}"
                                    name="{{ $field }}"
                                    type="text"
                                    value="{{ old($field, $leverancier->{$field} ?? '') }}"
                                    @class([
                                        'w-full rounded-none border-black focus:border-black focus:ring-black',
                                        'border-red-600' => $errors->has($field),
                                    ])
                                    @if (! in_array($field, ['Straatnaam', 'Huisnummer', 'Postcode', 'Stad'], true)) required @endif
                                    aria-describedby="{{ $field }}-error"
                                >
                                @error($field)
                                    <p id="{{ $field }}-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endforeach

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <button type="submit" class="inline-flex items-center justify-center border border-black bg-white px-4 py-2 font-medium text-black hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black">
                            Sla op
                        </button>
                        <x-nav-buttons :back="route('leverancier.wijzigen.show', $leverancier->Id)" wrapper-class="flex gap-4" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
