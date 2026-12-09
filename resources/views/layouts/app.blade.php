<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SOFT GRUNGE — Streetwear & Archive, Семей')</title>
    <link rel="stylesheet" href="/css/storefront.css">
    <link rel="stylesheet" href="/css/catalog.css">
    <link rel="stylesheet" href="/css/client-functional.css">
    <link rel="stylesheet" href="/css/profile.css">
    @stack('styles')
</head>
<body class="sg-body">
<a class="sg-skip" href="#sg-main">Перейти к содержимому</a>

<header class="sg-header">
    <div class="sg-shell sg-header-row">
        <button type="button" class="sg-icon sg-menu-toggle" aria-label="Открыть меню" id="sg-menu-btn">
            <i data-lucide="menu"></i>
        </button>
        <a class="sg-brand" href="{{ route('home') }}" aria-label="Soft Grunge — главная">
            <span></span>
        </a>
        <nav class="sg-desktop-nav" aria-label="Разделы магазина">
            <a href="{{ route('catalog', ['new' => 1]) }}">Новинки</a>
            <a href="{{ route('catalog', ['category' => 'clothes']) }}">Одежда</a>
            <a href="{{ route('catalog', ['category' => 'shoes']) }}">Обувь</a>
            <a href="{{ route('catalog', ['category' => 'accessories']) }}">Аксессуары</a>
            <a href="{{ route('compose') }}">Сеты</a>
            <a href="{{ route('info') }}">Инфо</a>
        </nav>
        <div class="sg-header-actions">
            <a class="sg-icon sg-header-search-link" href="{{ route('catalog', ['search' => 1]) }}" aria-label="Поиск">
                <i data-lucide="search"></i>
            </a>
            <a class="sg-icon" href="{{ route('favorites') }}" aria-label="Избранное">
                <i data-lucide="heart"></i>
            </a>
            <a class="sg-icon sg-desktop-action" href="{{ route('profile') }}" aria-label="Профиль">
                <i data-lucide="user-round"></i>
            </a>
            <a class="sg-icon sg-cart-icon" href="{{ route('cart') }}" aria-label="Корзина">
                <i data-lucide="shopping-bag"></i>
                <span id="sg-cart-badge" style="display:none">0</span>
            </a>
        </div>
    </div>
    <nav class="sg-shell sg-menu" id="sg-mobile-menu" aria-label="Меню" style="display:none">
        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('catalog') }}">Каталог</a>
        <a href="{{ route('compose') }}">Конструктор сетов</a>
        <a href="{{ route('catalog', ['new' => 1]) }}">Новинки</a>
        <a href="{{ route('orders') }}">Заказы</a>
        <a href="{{ route('favorites') }}">Избранное</a>
        <a href="{{ route('profile') }}">Профиль</a>
        <a href="{{ route('info') }}">О магазине</a>
    </nav>
</header>

<main id="sg-main">
    @yield('content')
</main>

<footer class="sg-footer">
    <div class="sg-shell sg-footer-grid">
        <div>
            <a class="sg-brand" href="{{ route('home') }}" aria-label="Soft Grunge"><span></span></a>
            <p class="sg-muted" style="margin-top:8px;max-width:340px;">
                Магазин одежды, обуви и аксессуаров в г. Семей. Ежедневное обновление остатков из МоегоСклада.
            </p>
        </div>
        <div class="sg-footer-links">
            <a href="{{ route('catalog') }}">Каталог</a>
            <a href="{{ route('compose') }}">Конструктор сетов</a>
            <a href="{{ route('info') }}">О магазине</a>
            <a href="{{ route('info.faq') }}">FAQ</a>
            <a href="{{ config('softgrunge.telegram_url') }}" target="_blank" rel="noopener">Telegram</a>
            <a href="{{ config('softgrunge.instagram_url') }}" target="_blank" rel="noopener">Instagram</a>
        </div>
    </div>
</footer>

<nav class="sg-tabs" aria-label="Основная навигация">
    @php($curr = request()->route()?->getName() ?? '')
    <a href="{{ route('home') }}" @if($curr === 'home') aria-current="page" @endif>
        <i data-lucide="house"></i><span>Главная</span>
    </a>
    <a href="{{ route('catalog') }}" @if(str_starts_with($curr, 'catalog')) aria-current="page" @endif>
        <i data-lucide="grid-2x2"></i><span>Каталог</span>
    </a>
    <a href="{{ route('orders') }}" @if(str_starts_with($curr, 'orders')) aria-current="page" @endif>
        <i data-lucide="shopping-bag"></i><span>Заказы</span>
    </a>
    <a href="{{ route('favorites') }}" @if($curr === 'favorites') aria-current="page" @endif>
        <i data-lucide="heart"></i><span>Избранное</span>
    </a>
    <a href="{{ route('profile') }}" @if(str_starts_with($curr, 'profile')) aria-current="page" @endif>
        <i data-lucide="user-round"></i><span>Профиль</span>
    </a>
</nav>

<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>
window.SGStore = (() => {
    const KEY = 'sg_storefront_v1';
    function read() {
        try {
            const raw = JSON.parse(localStorage.getItem(KEY) || 'null');
            if (raw && Array.isArray(raw.cart) && Array.isArray(raw.favorites)) return raw;
        } catch {}
        return { cart: [], favorites: [] };
    }
    function write(state) {
        localStorage.setItem(KEY, JSON.stringify(state));
        syncUI();
    }
    function syncUI() {
        const state = read();
        const total = state.cart.reduce((s, i) => s + (Number(i.quantity) || 1), 0);
        const badge = document.getElementById('sg-cart-badge');
        if (badge) {
            badge.textContent = String(total);
            badge.style.display = total > 0 ? '' : 'none';
        }
        document.querySelectorAll('[data-sg-fav]').forEach((btn) => {
            const id = Number(btn.getAttribute('data-sg-fav'));
            const active = state.favorites.includes(id);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            const svg = btn.querySelector('svg');
            if (svg) svg.setAttribute('fill', active ? 'currentColor' : 'none');
        });
    }
    function toggleFavorite(id) {
        const state = read();
        const idx = state.favorites.indexOf(id);
        if (idx >= 0) state.favorites.splice(idx, 1);
        else state.favorites.push(id);
        write(state);
    }
    function addToCart(item) {
        const state = read();
        const existing = state.cart.find((x) => x.productId === item.productId && x.variant === item.variant);
        if (existing) existing.quantity += Number(item.quantity || 1);
        else state.cart.push({ ...item, quantity: Number(item.quantity || 1) });
        write(state);
    }
    function updateQty(productId, variant, delta) {
        const state = read();
        const line = state.cart.find((x) => x.productId === productId && x.variant === variant);
        if (!line) return;
        line.quantity += delta;
        if (line.quantity <= 0) {
            state.cart = state.cart.filter((x) => !(x.productId === productId && x.variant === variant));
        }
        write(state);
    }
    function clearCart() {
        const state = read();
        state.cart = [];
        write(state);
    }
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
        syncUI();
        const menuBtn = document.getElementById('sg-menu-btn');
        const mobileMenu = document.getElementById('sg-mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                const open = mobileMenu.style.display === 'none';
                mobileMenu.style.display = open ? 'grid' : 'none';
            });
        }
        document.addEventListener('click', (e) => {
            const favBtn = e.target.closest('[data-sg-fav]');
            if (favBtn) {
                e.preventDefault();
                toggleFavorite(Number(favBtn.getAttribute('data-sg-fav')));
            }
        });
    });
    return { read, write, syncUI, toggleFavorite, addToCart, updateQty, clearCart };
})();
</script>
@stack('scripts')
</body>
</html>
