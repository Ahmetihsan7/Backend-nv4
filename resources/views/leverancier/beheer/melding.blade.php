<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6">
                <p class="text-base text-gray-900" role="status">{{ $melding }}</p>
                <p class="mt-2 text-sm text-gray-700">Je wordt over 3 seconden teruggebracht naar Leverancier Details.</p>

                <a href="{{ $redirectUrl }}" class="mt-4 inline-block text-blue-700 underline">
                    Ga direct naar Leverancier Details
                </a>

                <script>
                    window.setTimeout(function () {
                        window.location.href = {{ \Illuminate\Support\Js::from($redirectUrl) }};
                    }, 3000);
                </script>
            </div>
        </div>
    </div>
</x-app-layout>
