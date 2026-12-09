@extends('layouts.app')

@section('title', 'Вход для сотрудников — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen" style="max-width:440px;">
    <h1>Вход для персонала</h1>
    <form method="POST" action="{{ route('admin.login.submit') }}" class="sg-panel sg-form" style="margin-top:16px;">
        @csrf
        @if($errors->any())
            <p style="color:#ff8a8a;margin:0;">{{ $errors->first() }}</p>
        @endif
        <label>Email<input type="email" name="email" required placeholder="admin@softgrunge.kz"></label>
        <label>Пароль<input type="password" name="password" required></label>
        <button class="sg-button sg-wide" type="submit">Войти</button>
    </form>
</section>
@endsection
