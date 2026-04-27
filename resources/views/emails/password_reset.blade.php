@component('mail::message')

<!-- Header with logo and brand background -->
<div style="background:#f3f6f8;padding:18px;text-align:center;border-radius:6px;margin-bottom:18px;">
	<a href="{{ config('app.url') }}" style="display:inline-block;">
		<img src="{{ asset('img/' . rawurlencode('Logo Alena - 1.svg')) }}" alt="{{ config('app.name') }}" style="height:48px;max-width:220px;object-fit:contain;" />
	</a>
</div>

<h2 style="color:#111827;margin-top:0">{{ __('auth.mail_reset.subject') }}</h2>

<p style="color:#374151">{{ __('auth.mail_reset.line1') }}</p>

<!-- Custom button with inline styles for consistent appearance -->
<div style="text-align:center;margin:22px 0">
	<a href="{{ $url }}" style="background:#1f2937;color:#ffffff;padding:12px 28px;border-radius:8px;text-decoration:none;display:inline-block;font-weight:600;">{{ __('auth.mail_reset.Reset Password') }}</a>
</div>

<p style="color:#6b7280">{{ __('auth.mail_reset.line2', ['count' => $count]) }}</p>

<p style="color:#6b7280">{{ __('auth.mail_reset.line3') }}</p>

Area de Soporte Tecnico,<br>
{{ config('app.name') }}

@slot('subcopy')
Si tienes problemas al hacer clic en el botón "{{ __('auth.mail_reset.Reset Password') }}", copia y pega la siguiente URL en tu navegador:

[{{ $url }}]({{ $url }})
@endslot

@endcomponent
