<div {{ $attributes->merge(['class' => 'g-recaptcha', 'data-sitekey' => $siteKey]) }}></div>

@pushOnce('scripts', 'recaptcha-script')
  <script src="https://www.google.com/recaptcha/api.js?hl={{ rawurlencode($hl) }}" async defer></script>
@endPushOnce
