@extends('layouts.app')

@section('title', 'Избранное — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen">
    <h1>Избранное</h1>
    <div id="sg-fav-empty" style="display:none;">
        <x-empty-state type="favorites" />
    </div>
    <div class="sg-product-grid" id="sg-fav-grid" style="margin-top:16px;"></div>

    <dialog class="sg-dialog" id="sg-fav-size-dialog">
        <div class="sg-dialog-inner">
            <div class="sg-row">
                <h2 id="sg-fav-size-title">Выбрать размер</h2>
                <button type="button" class="sg-icon" onclick="document.getElementById('sg-fav-size-dialog').close()">×</button>
            </div>
            <div class="sg-sizes" id="sg-fav-size-list" style="margin-block:12px;"></div>
        </div>
    </dialog>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const { favorites } = window.SGStore.read();
    const empty = document.getElementById('sg-fav-empty');
    const grid = document.getElementById('sg-fav-grid');
    if (!favorites.length) { empty.style.display = 'block'; return; }

    const res = await fetch('/api/products?ids=' + favorites.join(','));
    const products = await res.json();
    if (!products.length) { empty.style.display = 'block'; return; }

    const dlg = document.getElementById('sg-fav-size-dialog');
    products.forEach((p) => {
        const card = document.createElement('article');
        card.className = 'sg-product-card';
        card.innerHTML = `
            <div class="sg-photo sg-card-photo">
                <a href="/catalog/${p.id}"><img src="${p.photo || ''}" alt="${p.title}" style="width:100%;height:100%;position:absolute;inset:0;"></a>
            </div>
            <a href="/catalog/${p.id}" class="sg-product-title">${p.title}</a>
            <div class="sg-price">${p.price ? new Intl.NumberFormat('ru-KZ').format(p.price) + ' ₸' : 'Цена по запросу'}</div>
            <button type="button" class="sg-button sg-outline sg-wide" style="margin-top:8px;">Выбрать размер</button>
        `;
        card.querySelector('button').addEventListener('click', () => {
            document.getElementById('sg-fav-size-title').textContent = p.title;
            const list = document.getElementById('sg-fav-size-list');
            list.innerHTML = '';
            (p.sizes || []).filter((s) => s.stock > 0).forEach((s) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'sg-size';
                b.textContent = s.sizeName;
                b.addEventListener('click', () => {
                    window.SGStore.addToCart({
                        productId: p.id,
                        variant: s.moyskladVariantId,
                        sizeName: s.sizeName,
                        title: p.title,
                        price: p.price || 0,
                        photo: p.photo,
                        quantity: 1,
                    });
                    dlg.close();
                    location.href = '{{ route('cart') }}';
                });
                list.appendChild(b);
            });
            dlg.showModal();
        });
        grid.appendChild(card);
    });
});
</script>
@endpush
