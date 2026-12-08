{{-- Mensagens de sucesso / erro dos formulários públicos (recebem o foco para leitores de ecrã). --}}
@if (session('form_success'))
    <div class="ed-alert ed-alert--success" role="status" tabindex="-1" data-focus>
        <i class="fa-light fa-circle-check" aria-hidden="true"></i>
        <div>
            <strong>{{ $successTitle }}</strong>
            @if (is_string(session('form_success'))) A referência do seu pedido é <strong>{{ session('form_success') }}</strong>.@endif
            {{ $successText }}
        </div>
    </div>
@endif
@if ($errors->any())
    <div class="ed-alert ed-alert--error" role="alert" tabindex="-1" data-focus>
        <i class="fa-light fa-triangle-exclamation" aria-hidden="true"></i>
        <div><strong>Verifique os campos assinalados.</strong>@error('attachments')<br>{{ $message }}@enderror</div>
    </div>
@endif
