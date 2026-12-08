{{-- Honeypot anti-spam (invisível para pessoas) e consentimento de tratamento de dados. --}}
<div class="ed-hp" aria-hidden="true">
    <label for="f_website">Deixe este campo vazio</label>
    <input type="text" id="f_website" name="website" tabindex="-1" autocomplete="off">
</div>
<div class="ed-consent {{ $errors->has('consent') ? 'has-error' : '' }}">
    <input type="checkbox" id="f_consent" name="consent" value="1" @checked(old('consent')) required>
    <label for="f_consent">
        Autorizo o tratamento dos dados indicados para efeitos de resposta a este pedido{{ $privacy ? ',' : '.' }}
        @if ($privacy)
            nos termos da <a href="{{ route('pages.show', $privacy) }}" target="_blank" rel="noopener">política de privacidade</a>.
        @endif
    </label>
    @error('consent')<small class="ed-field-error">{{ $message }}</small>@enderror
</div>
