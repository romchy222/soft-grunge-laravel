@extends('layouts.app')

@section('title', 'О магазине — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen">
    <h1>О магазине Soft Grunge</h1>
    <div class="sg-info-grid" style="margin-top:16px;">
        <img class="sg-store-photo" src="/soft-grunge/store.webp" alt="Soft Grunge Семей">
        <div class="sg-panel sg-info-copy">
            <h2>Шоурум в г. Семей</h2>
            <p class="sg-muted">Актуальный streetwear, архивная одежда, обувь и аксессуары. Все остатки синхронизируются с МоимСкладом.</p>
            <div class="sg-location"><i data-lucide="map-pin" style="width:16px;height:16px;"></i> Казахстан, г. Семей</div>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <a class="sg-button" href="{{ config('softgrunge.telegram_url') }}" target="_blank" rel="noopener">Написать в Telegram</a>
                <a class="sg-button sg-outline" href="{{ route('info.faq') }}">Частые вопросы (FAQ)</a>
            </div>
        </div>
    </div>
</section>
@endsection
