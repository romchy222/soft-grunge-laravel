@extends('layouts.app')

@section('title', 'Админ-панель — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen">
    <div class="sg-row" style="margin-bottom:18px;">
        <h1>Админ-панель</h1>
        <div style="display:flex;gap:8px;">
            <a class="sg-button sg-outline" href="{{ route('admin.products') }}">Товары</a>
            <form method="POST" action="{{ route('admin.sync') }}">
                @csrf
                <button class="sg-button" type="submit">Синхронизировать МС</button>
            </form>
        </div>
    </div>

    @if(session('saved'))
        <div class="sg-panel" style="padding:12px 16px;margin-bottom:16px;border-color:#5b7;">{{ session('saved') }}</div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-bottom:24px;">
        <div class="sg-panel" style="padding:14px;"><div class="sg-muted">Товаров</div><strong style="font-size:1.5rem;">{{ $stats['products'] }}</strong></div>
        <div class="sg-panel" style="padding:14px;"><div class="sg-muted">В наличии</div><strong style="font-size:1.5rem;">{{ $stats['in_stock'] }}</strong></div>
        <div class="sg-panel" style="padding:14px;"><div class="sg-muted">Заказов</div><strong style="font-size:1.5rem;">{{ $stats['orders'] }}</strong></div>
        <div class="sg-panel" style="padding:14px;"><div class="sg-muted">Покупателей</div><strong style="font-size:1.5rem;">{{ $stats['customers'] }}</strong></div>
        <div class="sg-panel" style="padding:14px;"><div class="sg-muted">Визиты (7д)</div><strong style="font-size:1.5rem;">{{ $stats['visits_7d'] }}</strong></div>
    </div>

    <div class="sg-panel" style="padding:16px;margin-bottom:20px;">
        <h2 style="margin-bottom:10px;">Последние заказы</h2>
        @forelse($recentOrders as $order)
            <div class="sg-row" style="padding-block:8px;border-bottom:1px solid #2b2c30;">
                <div>
                    <strong>{{ $order->order_number }}</strong> · {{ $order->customer_name }} ({{ $order->customer_phone }})
                    <div class="sg-muted" style="font-size:0.8rem;">{{ $order->type }} · МС: {{ $order->sync_status }}</div>
                </div>
                <strong>{{ $order->formattedTotal() }}</strong>
            </div>
        @empty
            <p class="sg-muted">Заказов пока нет.</p>
        @endforelse
    </div>

    <div class="sg-panel" style="padding:16px;">
        <h2 style="margin-bottom:10px;">Журнал действий (Audit Log)</h2>
        @forelse($auditLogs as $log)
            <div class="sg-row" style="padding-block:6px;border-bottom:1px solid #2b2c30;font-size:0.84rem;">
                <span>{{ $log->actor?->email ?? 'system' }} — {{ $log->action }} {{ $log->collection }}#{{ $log->document_id }}</span>
                <span class="sg-muted">{{ $log->created_at?->format('d.m H:i') }}</span>
            </div>
        @empty
            <p class="sg-muted">Записей пока нет.</p>
        @endforelse
    </div>
</section>
@endsection
