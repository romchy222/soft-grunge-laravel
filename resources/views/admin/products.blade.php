@extends('layouts.app')

@section('title', 'Управление товарами — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen">
    <div class="sg-row" style="margin-bottom:16px;">
        <h1>Товары (витрина)</h1>
        @if(auth()->user()?->isAdmin())
            <a class="sg-button sg-outline" href="{{ route('admin.dashboard') }}">Дашборд</a>
        @endif
    </div>

    @if(session('saved'))
        <div class="sg-panel" style="padding:12px 16px;margin-bottom:16px;border-color:#5b7;">{{ session('saved') }}</div>
    @endif

    <div style="display:grid;gap:14px;">
        @foreach($products as $product)
            <form method="POST" action="{{ route('admin.products.update', $product) }}" class="sg-panel" style="padding:16px;display:grid;gap:10px;">
                @csrf
                <div class="sg-row">
                    <div>
                        <strong>{{ $product->original_name }}</strong>
                        <span class="sg-muted" style="font-size:0.82rem;"> · Артикул: {{ $product->article ?: '—' }} · Цена МС: {{ $product->formattedPrice() }} · Остаток: {{ $product->total_stock }}</span>
                    </div>
                    <label style="display:flex;align-items:center;gap:6px;">
                        <input type="checkbox" name="is_new" value="1" @checked($product->is_new)> NEW
                    </label>
                </div>
                <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:8px;">
                    <input name="display_name" value="{{ $product->display_name }}" placeholder="Название для витрины" style="padding:8px;background:#111;color:#fff;border:1px solid #444;border-radius:8px;">
                    <select name="category" style="padding:8px;background:#111;color:#fff;border:1px solid #444;border-radius:8px;">
                        <option value="">Категория</option>
                        <option value="clothes" @selected($product->category === 'clothes')>Одежда</option>
                        <option value="shoes" @selected($product->category === 'shoes')>Обувь</option>
                        <option value="accessories" @selected($product->category === 'accessories')>Аксессуары</option>
                    </select>
                    <select name="sub_category" style="padding:8px;background:#111;color:#fff;border:1px solid #444;border-radius:8px;">
                        <option value="">Слот сета</option>
                        <option value="top" @selected($product->sub_category === 'top')>Верх</option>
                        <option value="bottom" @selected($product->sub_category === 'bottom')>Низ</option>
                        <option value="shoes" @selected($product->sub_category === 'shoes')>Обувь</option>
                        <option value="accessories" @selected($product->sub_category === 'accessories')>Аксессуары</option>
                    </select>
                </div>
                <textarea name="description" rows="2" placeholder="Описание товара" style="padding:8px;background:#111;color:#fff;border:1px solid #444;border-radius:8px;">{{ $product->description }}</textarea>
                <textarea name="materials" rows="2" placeholder="Состав и материалы" style="padding:8px;background:#111;color:#fff;border:1px solid #444;border-radius:8px;">{{ $product->materials }}</textarea>
                <div><button class="sg-button" type="submit" style="min-height:38px;padding:6px 16px;">Сохранить</button></div>
            </form>
        @endforeach
    </div>
</section>
@endsection
