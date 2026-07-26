@if (session()->has('success'))
    <div class="flash-message hidden" data-type="success" data-title="{{ __('site.flash.success') }}" data-message="{{ session('success') }}"></div>
@endif

@if (session()->has('error'))
    <div class="flash-message hidden" data-type="error" data-title="{{ __('site.flash.error') }}" data-message="{{ session('error') }}"></div>
@endif

@if (session()->has('warning'))
    <div class="flash-message hidden" data-type="warning" data-title="{{ __('site.flash.warning') }}" data-message="{{ session('warning') }}"></div>
@endif

@if (session()->has('info'))
    <div class="flash-message hidden" data-type="info" data-title="{{ __('site.flash.info') }}" data-message="{{ session('info') }}"></div>
@endif
