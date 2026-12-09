@extends('layouts.app')

@section('title', 'Конструктор сетов 2.0 — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen sg-compose">
    <h1>Конструктор сетов 2.0</h1>
    <p class="sg-muted" style="margin-bottom:16px;">Собирай образы из верха, низа, обуви и аксессуаров на бетонном холсте.</p>

    <div class="sg-compose-canvas" id="sg-canvas">
        @foreach([['top','Верх',50,23],['bottom','Низ',47,61],['shoes','Обувь',50,86],['accessories','Аксессуары',77,40]] as $slot)
            <button type="button" class="sg-canvas-placeholder" data-slot="{{ $slot[0] }}" style="left:{{ $slot[2] }}%;top:{{ $slot[3] }}%;">
                <span>+ {{ $slot[1] }}</span>
            </button>
        @endforeach
    </div>

    <div class="sg-panel sg-compose-controls">
        <div class="sg-compose-top-actions">
            <button type="button" class="sg-button sg-outline" id="sg-random-set">Случайный сет</button>
            <button type="button" class="sg-button sg-outline" id="sg-save-set">Сохранить образ</button>
            <button type="button" class="sg-button" id="sg-buy-set">Купить сет</button>
        </div>
        <p id="sg-compose-msg" class="sg-muted" style="margin:0;"></p>
    </div>

    <dialog class="sg-dialog" id="sg-slot-dialog">
        <div class="sg-dialog-inner">
            <div class="sg-row">
                <h2 id="sg-slot-title">Выбрать вещь</h2>
                <button type="button" class="sg-icon" onclick="document.getElementById('sg-slot-dialog').close()">×</button>
            </div>
            <div class="sg-product-grid" id="sg-slot-list" style="margin-top:12px;"></div>
        </div>
    </dialog>

    <dialog class="sg-dialog" id="sg-buy-set-dialog">
        <div class="sg-dialog-inner">
            <div class="sg-row">
                <h2>Выбор размеров для сета</h2>
                <button type="button" class="sg-icon" onclick="document.getElementById('sg-buy-set-dialog').close()">×</button>
            </div>
            <div id="sg-buy-set-items" style="display:grid;gap:12px;margin-block:12px;"></div>
            <button type="button" class="sg-button sg-wide" id="sg-confirm-buy-set">Добавить выбранные в корзину</button>
        </div>
    </dialog>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const bySlot = @json($bySlot);
    const slotLabels = { top: 'Верх', bottom: 'Низ', shoes: 'Обувь', accessories: 'Аксессуары' };
    const defaultPos = { top: { x: 50, y: 23 }, bottom: { x: 47, y: 61 }, shoes: { x: 50, y: 86 }, accessories: { x: 77, y: 40 } };
    const active = JSON.parse(localStorage.getItem('sg_compose_v2') || '{}');
    const canvas = document.getElementById('sg-canvas');
    const slotDlg = document.getElementById('sg-slot-dialog');
    const buyDlg = document.getElementById('sg-buy-set-dialog');

    function persist() {
        localStorage.setItem('sg_compose_v2', JSON.stringify(active));
    }

    function renderCanvas() {
        canvas.querySelectorAll('.sg-canvas-item').forEach((n) => n.remove());
        canvas.querySelectorAll('.sg-canvas-placeholder').forEach((p) => {
            const s = p.getAttribute('data-slot');
            p.style.display = active[s] ? 'none' : 'grid';
        });

        Object.entries(active).forEach(([slot, item]) => {
            if (!item) return;
            const el = document.createElement('div');
            el.className = 'sg-canvas-item';
            el.setAttribute('data-slot', slot);
            el.style.left = (item.x ?? defaultPos[slot].x) + '%';
            el.style.top = (item.y ?? defaultPos[slot].y) + '%';
            el.style.transform = `translate(-50%, -50%) scale(${item.scale ?? 1})`;
            el.innerHTML = `<img src="${item.image}" alt="${item.title}" style="width:100%;height:100%;"><span class="sg-canvas-item-badge">${item.title}</span>`;

            let dragging = false;
            el.addEventListener('pointerdown', (ev) => {
                dragging = true;
                el.setPointerCapture(ev.pointerId);
            });
            el.addEventListener('pointermove', (ev) => {
                if (!dragging) return;
                const rect = canvas.getBoundingClientRect();
                const x = Math.max(10, Math.min(90, ((ev.clientX - rect.left) / rect.width) * 100));
                const y = Math.max(10, Math.min(90, ((ev.clientY - rect.top) / rect.height) * 100));
                item.x = Math.round(x);
                item.y = Math.round(y);
                el.style.left = item.x + '%';
                el.style.top = item.y + '%';
            });
            el.addEventListener('pointerup', () => {
                if (dragging) { dragging = false; persist(); }
            });
            el.addEventListener('dblclick', () => openPicker(slot));
            canvas.appendChild(el);
        });
    }

    function openPicker(slot) {
        document.getElementById('sg-slot-title').textContent = slotLabels[slot] || 'Выбрать';
        const list = document.getElementById('sg-slot-list');
        list.innerHTML = '';
        (bySlot[slot] || []).forEach((p) => {
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'sg-panel';
            card.style.cssText = 'padding:8px;text-align:left;cursor:pointer;display:grid;gap:6px;';
            card.innerHTML = `<div class="sg-photo" style="aspect-ratio:1;"><img src="${p.image || ''}" style="width:100%;height:100%;"></div><strong style="font-size:0.82rem;">${p.title}</strong><span class="sg-muted" style="font-size:0.78rem;">${p.price} ₸</span>`;
            card.addEventListener('click', () => {
                active[slot] = { ...p, ...defaultPos[slot], scale: 1 };
                persist();
                renderCanvas();
                slotDlg.close();
            });
            list.appendChild(card);
        });
        slotDlg.showModal();
    }

    canvas.querySelectorAll('.sg-canvas-placeholder').forEach((btn) => {
        btn.addEventListener('click', () => openPicker(btn.getAttribute('data-slot')));
    });

    document.getElementById('sg-random-set').addEventListener('click', () => {
        ['top', 'bottom', 'shoes', 'accessories'].forEach((slot) => {
            const arr = bySlot[slot] || [];
            if (arr.length) {
                const pick = arr[Math.floor(Math.random() * arr.length)];
                active[slot] = { ...pick, ...defaultPos[slot], scale: 1 };
            }
        });
        persist();
        renderCanvas();
    });

    document.getElementById('sg-save-set').addEventListener('click', async () => {
        const items = Object.entries(active).filter(([, v]) => v).map(([slot, v]) => ({ slot, product_id: v.id, x: v.x, y: v.y, scale: v.scale }));
        if (!items.length) return;
        const res = await fetch('{{ route('compose.save') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ title: 'Мой образ ' + new Date().toLocaleDateString('ru-RU'), items }),
        });
        const data = await res.json();
        document.getElementById('sg-compose-msg').textContent = data.guest
            ? 'Образ сохранён в браузере (войдите в профиль для сохранения в ЛК).'
            : 'Образ сохранён в личном кабинете!';
    });

    document.getElementById('sg-buy-set').addEventListener('click', () => {
        const entries = Object.entries(active).filter(([, v]) => v);
        if (!entries.length) return;
        const container = document.getElementById('sg-buy-set-items');
        container.innerHTML = '';
        entries.forEach(([slot, item]) => {
            const inStock = (item.sizes || []).filter((s) => (s.stock || 0) > 0);
            const row = document.createElement('div');
            row.className = 'sg-panel';
            row.style.cssText = 'padding:10px;display:flex;justify-content:space-between;align-items:center;gap:10px;';
            const opts = inStock.map((s) => `<option value="${s.moyskladVariantId}" data-label="${s.sizeName}">${s.sizeName} (${s.stock} шт.)</option>`).join('');
            row.innerHTML = `<div><strong>${item.title}</strong><div class="sg-muted" style="font-size:0.8rem;">${item.price} ₸</div></div>
                <select class="sg-set-size-select" data-slot="${slot}" style="padding:8px;background:#111;color:#fff;border:1px solid #444;border-radius:8px;">${opts || '<option value="">Нет в наличии</option>'}</select>`;
            container.appendChild(row);
        });
        buyDlg.showModal();
    });

    document.getElementById('sg-confirm-buy-set').addEventListener('click', () => {
        let added = 0;
        document.querySelectorAll('.sg-set-size-select').forEach((sel) => {
            const slot = sel.getAttribute('data-slot');
            const item = active[slot];
            const opt = sel.selectedOptions[0];
            if (!item || !sel.value) return;
            window.SGStore.addToCart({
                productId: item.id,
                variant: sel.value,
                sizeName: opt?.getAttribute('data-label') || '',
                title: item.title,
                price: item.price,
                photo: item.image,
                quantity: 1,
            });
            added++;
        });
        buyDlg.close();
        if (added > 0) location.href = '{{ route('cart') }}';
    });

    renderCanvas();
})();
</script>
@endpush
