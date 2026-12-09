@extends('layouts.app')

@section('title', $product->title() . ' — SOFT GRUNGE')

@section('content')
@php
$photos = $product->images ?? [];
$sizes = $product->sizes ?? [];
@endphp

<section class="sg-shell sg-screen">
    <a class="sg-back" href="{{ route('catalog') }}">
        <i data-lucide="arrow-left" style="width:17px;height:17px;"></i> Каталог
    </a>

    <div class="sg-detail">
        <div class="sg-gallery">
            <div class="sg-photo sg-main-photo">
                @if($product->primaryPhoto())
                    <img id="sg-main-img" src="{{ $product->primaryPhoto() }}" alt="{{ $product->title() }}" style="width:100%;height:100%;position:absolute;inset:0;">
                @else
                    <i data-lucide="image-off"></i>
                @endif
            </div>
            @if(count($photos) > 1)
                <div class="sg-thumbnails">
                    @foreach($photos as $idx => $p)
                        @php($src = is_array($p) ? ($p['card'] ?? $p['url'] ?? '') : $p)
                        <button type="button" class="sg-photo" aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}" data-thumb-src="{{ $src }}">
                            <img src="{{ $src }}" alt="Фото {{ $idx + 1 }}" style="width:100%;height:100%;position:absolute;inset:0;">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="sg-detail-copy">
            <h1>{{ $product->title() }}</h1>
            @if($product->article)
                <p class="sg-detail-article">Артикул: {{ $product->article }}</p>
            @endif
            <div class="sg-price">
                {{ $product->formattedPrice() }}
                @if($product->formattedOldPrice())
                    <del>{{ $product->formattedOldPrice() }}</del>
                @endif
            </div>

            <div class="sg-picker">
                @if(count($sizes) > 0)
                    <div class="sg-picker-head">
                        <h2>Размер</h2>
                        <button type="button" class="sg-size-guide-trigger" id="sg-open-size-guide">
                            <i data-lucide="ruler" style="width:15px;height:15px;"></i> Размерная сетка
                        </button>
                    </div>
                    <div class="sg-sizes" id="sg-detail-sizes">
                        @foreach($sizes as $sz)
                            <button
                                type="button"
                                class="sg-size {{ ($sz['stock'] ?? 0) <= 0 ? 'sg-size-out' : '' }}"
                                data-variant="{{ $sz['moyskladVariantId'] ?? '' }}"
                                data-label="{{ $sz['sizeName'] ?? '' }}"
                                data-stock="{{ (int) ($sz['stock'] ?? 0) }}"
                                aria-pressed="false"
                            >{{ $sz['sizeName'] ?? '' }}</button>
                        @endforeach
                    </div>
                @endif
                <p class="sg-muted" id="sg-stock-status" aria-live="polite"></p>
                <div id="sg-action-area">
                    <button type="button" class="sg-button sg-wide" id="sg-add-to-cart" disabled>
                        <i data-lucide="shopping-cart" style="width:18px;height:18px;"></i> Выберите размер
                    </button>
                </div>
                <div id="sg-preorder-box" style="display:none;">
                    <x-empty-state type="stock">
                        <button type="button" class="sg-button" id="sg-open-preorder">Запросить размер</button>
                    </x-empty-state>
                </div>
            </div>

            <button type="button" class="sg-button sg-outline sg-wide" data-sg-fav="{{ $product->id }}" aria-pressed="false">
                <i data-lucide="heart" style="width:19px;height:19px;"></i> В избранное
            </button>

            <details class="sg-panel sg-accordion" @if(trim((string) $product->description) !== '') open @endif>
                <summary>Описание</summary>
                <p class="sg-description">
                    {{ trim((string) $product->description) !== '' ? $product->description : 'Подробные замеры, посадку и дополнительные фото этого товара можно уточнить у менеджера Soft Grunge в Telegram перед оформлением заказа.' }}
                </p>
            </details>

            <details class="sg-panel sg-accordion" @if(trim((string) $product->materials) !== '') open @endif>
                <summary>Состав и материалы</summary>
                <p class="sg-description">
                    {{ trim((string) $product->materials) !== '' ? $product->materials : 'Точный состав ткани, плотность материала и рекомендации по уходу указаны на бирке изделия — менеджер отправит фото бирки в Telegram.' }}
                </p>
            </details>

            <details class="sg-panel sg-accordion" id="sg-size-guide-details">
                <summary>Размерная сетка</summary>
                <div class="sg-size-guide">
                    @if($sizeKind === 'shoes')
                        <table class="sg-size-table">
                            <thead><tr><th>Размер EU</th><th>Длина стопы, см</th></tr></thead>
                            <tbody>
                                @foreach([['36','23.0'],['37','23.5'],['38','24.0'],['39','24.5'],['40','25.5'],['41','26.0'],['42','26.5'],['43','27.5'],['44','28.0'],['45','29.0'],['46','29.5']] as $r)
                                    <tr><td>{{ $r[0] }}</td><td>{{ $r[1] }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    @elseif($sizeKind === 'clothes')
                        <table class="sg-size-table">
                            <thead><tr><th>Размер</th><th>Грудь, см</th><th>Талия, см</th><th>Рост, см</th></tr></thead>
                            <tbody>
                                @foreach([['XS','84–88','68–72','160–170'],['S','88–94','72–78','165–175'],['M','94–100','78–84','170–180'],['L','100–106','84–90','175–185'],['XL','106–112','90–96','180–190'],['XXL','112–118','96–104','182–195']] as $r)
                                    <tr><td>{{ $r[0] }}</td><td>{{ $r[1] }}</td><td>{{ $r[2] }}</td><td>{{ $r[3] }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="sg-size-note">Большинство аксессуаров поставляется в универсальном размере (One Size). Точные габариты уточняйте у менеджера в Telegram.</p>
                    @endif
                </div>
            </details>
        </div>
    </div>

    <dialog class="sg-dialog" id="sg-preorder-dialog">
        <div class="sg-dialog-inner">
            <div class="sg-row">
                <h2>Запросить размер <span id="sg-preorder-size-label"></span></h2>
                <button type="button" class="sg-icon" onclick="document.getElementById('sg-preorder-dialog').close()">×</button>
            </div>
            <form class="sg-form" id="sg-preorder-form" style="padding:0;">
                <label>Имя<input required name="customerName" placeholder="Ваше имя" value="{{ auth()->user()?->first_name }}"></label>
                <label>Телефон<input required name="customerPhone" placeholder="+7 777 000 00 00" value="{{ auth()->user()?->phone }}"></label>
                <label>Комментарий<textarea name="comment" rows="2" placeholder="Пожелания по размеру"></textarea></label>
                <button class="sg-button sg-wide" type="submit">Отправить предзаказ</button>
                <p id="sg-preorder-msg" class="sg-muted"></p>
            </form>
        </div>
    </dialog>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const product = {
        productId: {{ $product->id }},
        title: @json($product->title()),
        price: {{ $product->price ?? 0 }},
        photo: @json($product->primaryPhoto()),
    };
    let selected = null;

    document.querySelectorAll('[data-thumb-src]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('sg-main-img').src = btn.getAttribute('data-thumb-src');
            document.querySelectorAll('[data-thumb-src]').forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
        });
    });

    const guideBtn = document.getElementById('sg-open-size-guide');
    const guideDetails = document.getElementById('sg-size-guide-details');
    if (guideBtn && guideDetails) {
        guideBtn.addEventListener('click', () => {
            guideDetails.open = true;
            guideDetails.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    }

    const addBtn = document.getElementById('sg-add-to-cart');
    const stockStatus = document.getElementById('sg-stock-status');
    const preorderBox = document.getElementById('sg-preorder-box');
    const actionArea = document.getElementById('sg-action-area');

    document.querySelectorAll('#sg-detail-sizes .sg-size').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#sg-detail-sizes .sg-size').forEach((b) => b.setAttribute('aria-pressed', 'false'));
            btn.setAttribute('aria-pressed', 'true');
            selected = {
                variant: btn.getAttribute('data-variant'),
                sizeName: btn.getAttribute('data-label'),
                stock: Number(btn.getAttribute('data-stock')),
            };
            if (selected.stock <= 0) {
                stockStatus.textContent = '';
                actionArea.style.display = 'none';
                preorderBox.style.display = 'block';
                document.getElementById('sg-preorder-size-label').textContent = selected.sizeName;
            } else {
                preorderBox.style.display = 'none';
                actionArea.style.display = 'block';
                stockStatus.textContent = `В наличии — ${selected.stock} шт.`;
                addBtn.disabled = false;
                addBtn.innerHTML = 'В корзину';
            }
        });
    });

    addBtn?.addEventListener('click', () => {
        if (!selected || selected.stock <= 0) return;
        window.SGStore.addToCart({
            productId: product.productId,
            variant: selected.variant,
            sizeName: selected.sizeName,
            title: product.title,
            price: product.price,
            photo: product.photo,
            quantity: 1,
        });
        addBtn.textContent = 'Добавлено · Перейти в корзину';
        addBtn.onclick = () => { location.href = '{{ route('cart') }}'; };
    });

    const preDlg = document.getElementById('sg-preorder-dialog');
    document.getElementById('sg-open-preorder')?.addEventListener('click', () => preDlg?.showModal());
    document.getElementById('sg-preorder-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!selected) return;
        const fd = new FormData(e.target);
        const res = await fetch('{{ route('orders.create') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                idempotencyKey: crypto.randomUUID(),
                type: 'preorder',
                customerName: fd.get('customerName'),
                customerPhone: fd.get('customerPhone'),
                comment: fd.get('comment'),
                items: [{ productId: product.productId, variant: selected.variant, quantity: 1 }],
            }),
        });
        const data = await res.json();
        document.getElementById('sg-preorder-msg').textContent = data.ok
            ? `Заявка ${data.orderNumber} отправлена! Менеджер напишет в Telegram.`
            : (data.error || 'Ошибка отправки');
    });
})();
</script>
@endpush
