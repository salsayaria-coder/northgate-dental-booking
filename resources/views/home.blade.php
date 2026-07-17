{{--
    The public landing page: one scrolling page with anchor navigation.
    Each section lives in its own partial under resources/views/partials.
--}}
<x-public-layout>
    @include('partials.hero')
    @include('partials.services')
    @include('partials.dentists')
    @include('partials.trust')
    @include('partials.booking')
    @include('partials.contact')
</x-public-layout>
