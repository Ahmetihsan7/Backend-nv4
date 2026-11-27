@props(['back', 'wrapperClass' => 'flex gap-4 mt-6'])

@php
    $previous = url()->previous();
    $isSafePrevious = $previous !== url()->current()
        && parse_url($previous, PHP_URL_HOST) === request()->getHost();
    $backUrl = $isSafePrevious ? $previous : $back;
@endphp

<div class="{{ $wrapperClass }}">
    <a href="{{ $backUrl }}" class="inline-flex items-center justify-center border border-black bg-white px-4 py-2 font-medium text-black no-underline hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black">
        Terug
    </a>
    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center border border-black bg-white px-4 py-2 font-medium text-black no-underline hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black">
        Home
    </a>
</div>