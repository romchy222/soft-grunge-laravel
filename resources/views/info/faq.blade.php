@extends('layouts.app')

@section('title', 'FAQ — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen">
    <h1>Вопросы и ответы</h1>
    <div class="sg-faq" style="display:grid;gap:10px;margin-top:16px;">
        <details class="sg-panel sg-accordion" open>
            <summary>Как происходит оплата и доставка?</summary>
            <p>После оформления заказа на сайте менеджер связывается с вами в Telegram и согласовывает удобный способ оплаты (наличные, Kaspi QR/Red/Рассрочка) и доставки.</p>
        </details>
        <details class="sg-panel sg-accordion">
            <summary>Как работает кэшбэк 5%?</summary>
            <p>5% начисляется только на сумму, фактически оплаченную наличными. На списанные бонусы и оплаты через Kaspi QR/Red/Рассрочку бонусы не начисляются.</p>
        </details>
        <details class="sg-panel sg-accordion">
            <summary>Что делать, если нужного размера нет в наличии?</summary>
            <p>Выберите отсутствующий размер на странице товара и нажмите «Запросить размер» — заявка уйдёт в Telegram и МойСклад с пометкой предзаказа.</p>
        </details>
        <a class="sg-button" href="{{ route('catalog') }}">Перейти в каталог</a>
    </div>
</section>
@endsection
