@props(['type' => 'search', 'actionUrl' => null, 'actionLabel' => null])

@php
$states = [
    'cart' => ['Корзина пуста', 'Корзина пуста. Добавь товары, которые тебе понравились.', '/catalog', 'Перейти в каталог'],
    'favorites' => ['Избранное пусто', 'Здесь пока ничего нет. Сохраняй понравившиеся вещи.', '/catalog', 'Смотреть товары'],
    'search' => ['Ничего не найдено', 'По вашему запросу ничего не найдено.', '/catalog', 'Сбросить фильтры'],
    'orders' => ['Нет заказов', 'Ты ещё не оформлял заказы.', '/catalog', 'Перейти в каталог'],
    'stock' => ['Размер недоступен', 'Этот размер сейчас недоступен.', null, 'Запросить размер'],
    'error' => ['Ошибка загрузки', 'Не удалось загрузить данные. Попробуйте ещё раз.', url()->current(), 'Повторить'],
    '404' => ['404', 'Такой страницы больше нет или ссылка неверная.', '/', 'На главную'],
    '500' => ['Техническая проблема', 'Возникла техническая проблема. Попробуйте немного позже.', url()->current(), 'Повторить'],
];
[$title, $text, $defaultUrl, $defaultLabel] = $states[$type] ?? $states['search'];
$href = $actionUrl ?? $defaultUrl;
$btnText = $actionLabel ?? $defaultLabel;
@endphp

<div class="sg-panel sg-empty" style="text-align:center;padding:32px 20px;display:grid;gap:10px;justify-items:center;">
    <strong style="font-size:1.1rem;text-transform:uppercase;">{{ $title }}</strong>
    <p class="sg-muted" style="margin:0;max-width:360px;">{{ $text }}</p>
    @if($slot->isNotEmpty())
        {{ $slot }}
    @elseif($href)
        <a class="sg-button" href="{{ $href }}" style="margin-top:6px;">{{ $btnText }}</a>
    @endif
</div>
