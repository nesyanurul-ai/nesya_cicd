@if (config('services.turnstile.enabled') && config('services.turnstile.site_key'))
    <div class="mt-4">
        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light"></div>
        <x-input-error :messages="$errors->get('captcha_token')" class="mt-2" />
    </div>
@endif
