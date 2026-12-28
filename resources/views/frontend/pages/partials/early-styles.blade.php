{{-- Loaded ahead of the header markup so the old design never paints while the page is still arriving.
     The same partials are included again in the layout, which keeps their place in the cascade. --}}
@include('frontend.pages.partials.site-theme')
@include('frontend.pages.partials.layouts')
@include('frontend.pages.partials.table-theme')
@include('frontend.pages.partials.distinct')
@include('frontend.pages.partials.icons')
@include('frontend.pages.partials.account-theme')
@if (request()->is('/'))
    @include('frontend.pages.partials.home-theme')
@endif
