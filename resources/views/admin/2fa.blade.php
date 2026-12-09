@extends('layouts.app')

@section('title', 'Telegram 2FA — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen" style="max-width:440px;">
    <h1>Подтверждение входа (2FA)</h1>
    <p class="sg-muted">Одноразовый код отправлен в Telegram-бот.</p>
    @if(session('dev2fa'))
        <div class="sg-panel" style="padding:10px;margin-bottom:10px;">Код (dev): <strong>{{ session('dev2fa') }}</strong></div>
    @endif
    <form method="POST" action="{{ route('admin.2fa.verify') }}" class="sg-panel sg-form">
        @csrf
        @if($errors->any())
            <p style="color:#ff8a8a;margin:0;">{{ $errors->first() }}</p>
        @endif
        <label>Код 2FA<input name="code" required placeholder="6 цифр"></label>
        <button class="sg-button sg-wide" type="submit">Подтвердить</button>
    </form>
</section>
@endsection
