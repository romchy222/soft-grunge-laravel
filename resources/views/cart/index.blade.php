@extends('layouts.app')

@section('title', 'Корзина и оформление — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen">
    <h1>Корзина</h1>

    <div id="sg-cart-empty" style="display:none;">
        <x-empty-state type="cart" />
    </div>

    <div class="sg-cart-layout" id="sg-cart-content" style="display:none;">
        <div id="sg-cart-lines" style="display:grid;gap:10px;align-content:start;"></div>

        <aside class="sg-panel" style="padding:18px;display:grid;gap:14px;align-content:start;">
            <div class="sg-row">
                <span>Итого</span>
                <strong id="sg-cart-total" style="font-size:1.25rem;">0 ₸</strong>
            </div>
            <p class="sg-muted" style="font-size:0.84rem;margin:0;">
                После оформления менеджер подтвердит наличие, оплату и доставку вручную в Telegram.
            </p>
            <form class="sg-form" id="sg-checkout-form" style="padding:0;gap:10px;">
                <label>Имя<input required name="customerName" placeholder="Имя" value="{{ auth()->user()?->first_name }}"></label>
                <label>Телефон<input required name="customerPhone" placeholder="+7 777 000 00 00" value="{{ auth()->user()?->phone }}"></label>
                <label>Комментарий<textarea name="comment" rows="2" placeholder="Пожелания к заказу"></textarea></label>
                <button class="sg-button sg-wide" type="submit" id="sg-checkout-submit">Оформить заказ</button>
                <p id="sg-checkout-error" style="color:#ff8a8a;margin:0;font-size:0.86rem;"></p>
            </form>
        </aside>
    </div>

    <div class="sg-panel" id="sg-order-success" style="display:none;padding:28px;text-align:center;">
        <h2>Заказ <span id="sg-order-num"></span> оформлен</h2>
        <p class="sg-muted">Мы уже передали заявку в Telegram — менеджер свяжется с вами в ближайшее время.</p>
        <a class="sg-button" href="{{ route('catalog') }}" style="margin-top:12px;">Вернуться в каталог</a>
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const idempotencyKey = crypto.randomUUID();
    function render() {
        const { cart } = window.SGStore.read();
        const empty = document.getElementById('sg-cart-empty');
        const content = document.getElementById('sg-cart-content');
        const linesEl = document.getElementById('sg-cart-lines');
        if (!cart.length) {
            empty.style.display = 'block';
            content.style.display = 'none';
            return;
        }
        empty.style.display = 'none';
        content.style.display = 'grid';
        linesEl.innerHTML = '';
        let total = 0;
        cart.forEach((item) => {
            total += (Number(item.price) || 0) * (Number(item.quantity) || 1);
            const row = document.createElement('div');
            row.className = 'sg-panel sg-cart-line';
            row.innerHTML = `
                <div class="sg-photo" style="aspect-ratio:1;"><img src="${item.photo || ''}" alt="${item.title}" style="width:100%;height:100%;"></div>
                <div>
                    <a href="/catalog/${item.productId}"><strong>${item.title}</strong></a>
                    <div class="sg-muted" style="font-size:0.84rem;">Размер: ${item.sizeName}</div>
                    <div style="margin-top:4px;font-weight:700;">${new Intl.NumberFormat('ru-KZ').format(item.price)} ₸</div>
                </div>
                <div class="sg-cart-controls">
                    <div class="sg-quantity">
                        <button type="button" data-q="-1">−</button>
                        <span>${item.quantity}</span>
                        <button type="button" data-q="1">+</button>
                    </div>
                </div>
            `;
            row.querySelector('[data-q="-1"]').addEventListener('click', () => { window.SGStore.updateQty(item.productId, item.variant, -1); render(); });
            row.querySelector('[data-q="1"]').addEventListener('click', () => { window.SGStore.updateQty(item.productId, item.variant, 1); render(); });
            linesEl.appendChild(row);
        });
        document.getElementById('sg-cart-total').textContent = new Intl.NumberFormat('ru-KZ').format(total) + ' ₸';
    }

    document.getElementById('sg-checkout-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const err = document.getElementById('sg-checkout-error');
        err.textContent = '';
        const { cart } = window.SGStore.read();
        const fd = new FormData(e.target);
        const btn = document.getElementById('sg-checkout-submit');
        btn.disabled = true;
        try {
            const res = await fetch('{{ route('orders.create') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    idempotencyKey,
                    type: 'order',
                    customerName: fd.get('customerName'),
                    customerPhone: fd.get('customerPhone'),
                    comment: fd.get('comment'),
                    items: cart.map((i) => ({ productId: i.productId, variant: i.variant, quantity: i.quantity })),
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                err.textContent = data.error || 'Не удалось оформить заказ.';
                btn.disabled = false;
                return;
            }
            window.SGStore.clearCart();
            document.getElementById('sg-cart-content').style.display = 'none';
            document.getElementById('sg-order-num').textContent = data.orderNumber;
            document.getElementById('sg-order-success').style.display = 'block';
        } catch {
            err.textContent = 'Ошибка соединения. Попробуйте ещё раз.';
            btn.disabled = false;
        }
    });

    document.addEventListener('DOMContentLoaded', render);
})();
</script>
@endpush
