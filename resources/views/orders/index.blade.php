@extends('layouts.app')

@section('title', 'Мои заказы — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen">
    <h1>Заказы</h1>

    @if(!auth()->check())
        <div class="sg-panel" style="padding:20px;display:grid;gap:10px;justify-items:start;">
            <p class="sg-muted" style="margin:0;">Войдите по номеру телефона, чтобы видеть историю заказов.</p>
            <a class="sg-button" href="{{ route('profile') }}">Войти в профиль</a>
        </div>
    @elseif($orders->isEmpty())
        <x-empty-state type="orders" />
    @else
        <div style="display:grid;gap:12px;">
            @foreach($orders as $order)
                <article class="sg-panel" style="padding:16px;display:grid;gap:8px;">
                    <div class="sg-row">
                        <strong>Заказ {{ $order->order_number }}</strong>
                        <span class="sg-pill" style="min-height:28px;font-size:0.75rem;">{{ $order->statusLabel() }}</span>
                    </div>
                    <div class="sg-muted" style="font-size:0.84rem;">
                        {{ $order->created_at->format('d.m.Y H:i') }} · {{ $order->type === 'preorder' ? 'Предзаказ' : 'Заказ' }}
                    </div>
                    <ul style="margin:0;padding-left:18px;font-size:0.88rem;">
                        @foreach($order->items ?? [] as $item)
                            <li>{{ $item['title'] ?? 'Товар' }} ({{ $item['sizeName'] ?? '-' }}) × {{ $item['quantity'] ?? 1 }}</li>
                        @endforeach
                    </ul>
                    <strong>Итого: {{ $order->formattedTotal() }}</strong>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
