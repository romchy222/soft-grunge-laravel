@extends('layouts.app')

@section('title', 'SOFT GRUNGE — Streetwear & Archive, Семей')

@section('content')
<section class="sg-hero-editorial" aria-label="Коллекции Soft Grunge" id="sg-hero-slider">
    <div class="sg-hero-media">
        <img id="sg-hero-img" src="/soft-grunge/hero-winter-drop.webp" alt="WINTER DROP" style="width:100%;height:100%;position:absolute;inset:0;object-fit:cover;object-position:center 25%;">
        <div class="sg-hero-editorial-shade"></div>
    </div>

    <button type="button" class="sg-hero-arrow sg-hero-arrow-prev" aria-label="Предыдущий слайд" data-hero-step="-1">
        <i data-lucide="chevron-left"></i>
    </button>

    <div class="sg-shell sg-hero-editorial-inner">
        <div class="sg-hero-editorial-copy">
            <span class="sg-hero-editorial-eyebrow" id="sg-hero-eyebrow">НОВАЯ КОЛЛЕКЦИЯ</span>
            <h1 class="sg-hero-editorial-title">
                <span id="sg-hero-top">WINTER</span>
                <span id="sg-hero-bottom">DROP</span>
            </h1>
            <p class="sg-hero-editorial-sub" id="sg-hero-sub">КУРТКИ / ХУДИ / ОБУВЬ / АКСЕССУАРЫ</p>
            <a class="sg-hero-editorial-cta" id="sg-hero-cta" href="{{ route('catalog', ['new' => 1]) }}">
                <span id="sg-hero-cta-text">ПЕРЕЙТИ В КОЛЛЕКЦИЮ</span>
                <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
            </a>
        </div>
    </div>

    <button type="button" class="sg-hero-arrow sg-hero-arrow-next" aria-label="Следующий слайд" data-hero-step="1">
        <i data-lucide="chevron-right"></i>
    </button>

    <div class="sg-hero-dots" role="tablist" aria-label="Выбор слайда">
        <button type="button" role="tab" aria-selected="true" class="sg-hero-dot" data-hero-idx="0" aria-label="Слайд 1"></button>
        <button type="button" role="tab" aria-selected="false" class="sg-hero-dot" data-hero-idx="1" aria-label="Слайд 2"></button>
        <button type="button" role="tab" aria-selected="false" class="sg-hero-dot" data-hero-idx="2" aria-label="Слайд 3"></button>
    </div>
</section>

<div class="sg-shell sg-home">
    @if($newArrivals->isNotEmpty())
        <section class="sg-home-section" aria-labelledby="sg-home-new-heading">
            <div class="sg-home-section-head">
                <div>
                    <h2 id="sg-home-new-heading">Новинки</h2>
                </div>
                <a class="sg-text-link sg-home-more" href="{{ route('catalog', ['new' => 1]) }}">
                    Смотреть все <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
                </a>
            </div>
            <div class="sg-product-grid">
                @foreach($newArrivals as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="sg-home-section sg-home-categories" aria-labelledby="sg-home-cat-heading">
        <div class="sg-home-section-head">
            <div>
                <span class="sg-home-eyebrow">CATEGORIES · НАВИГАЦИЯ</span>
                <h2 id="sg-home-cat-heading">Категории</h2>
            </div>
            <a class="sg-text-link sg-home-more" href="{{ route('catalog') }}">
                Все товары <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
            </a>
        </div>
        <div class="sg-home-category-grid" aria-label="Категории товаров">
            @foreach($categories as $cat)
                <a class="sg-category sg-home-category-card" href="{{ route('catalog', ['category' => $cat['value']]) }}">
                    <img src="{{ $cat['image'] }}" alt="" loading="lazy" style="width:100%;height:100%;position:absolute;inset:0;">
                    <span>
                        {{ $cat['label'] }}
                        <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    @if($popular->isNotEmpty())
        <section class="sg-home-section" aria-labelledby="sg-home-popular-heading">
            <div class="sg-home-section-head">
                <div>
                    <span class="sg-home-eyebrow">CURATED SELECTION · В НАЛИЧИИ</span>
                    <h2 id="sg-home-popular-heading">Популярные товары</h2>
                </div>
                <a class="sg-text-link sg-home-more" href="{{ route('catalog') }}">
                    Весь каталог <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
                </a>
            </div>
            <div class="sg-product-grid">
                @foreach($popular as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="sg-home-section" aria-labelledby="sg-home-collections-heading">
        <div class="sg-home-section-head">
            <div>
                <span class="sg-home-eyebrow">EDITORIAL · СЕРВИСЫ И ПОДБОРКИ</span>
                <h2 id="sg-home-collections-heading">Коллекции и возможности</h2>
            </div>
        </div>
        <div class="sg-home-editorial-grid">
            <a href="{{ route('compose') }}" class="sg-panel sg-home-editorial-card">
                <span class="sg-home-editorial-badge">
                    <i data-lucide="sparkles" style="width:16px;height:16px;"></i> FLAT-LAY STUDIO
                </span>
                <div>
                    <h3>Конструктор сетов 2.0</h3>
                    <p>Собирай образы из верха, низа, обуви и аксессуаров на бетонном холсте.</p>
                </div>
                <span class="sg-home-editorial-cta">
                    Собрать образ <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                </span>
            </a>

            <a href="{{ route('profile') }}#cashback" class="sg-panel sg-home-editorial-card sg-home-cashback">
                <span class="sg-home-editorial-badge">
                    <i data-lucide="percent" style="width:16px;height:16px;"></i> LOYALTY CLUB
                </span>
                <div>
                    <h3>Кэшбэк 5% бонусами</h3>
                    <p>Начисляем 5% за покупки наличными. Оплата Kaspi QR, Red и в рассрочку.</p>
                </div>
                <span class="sg-home-editorial-cta">
                    Условия и баланс <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                </span>
            </a>

            <a href="{{ route('info') }}" class="sg-panel sg-home-store sg-home-editorial-store">
                <img src="/soft-grunge/store.webp" alt="" loading="lazy" style="width:100%;height:100%;position:absolute;inset:0;object-fit:cover;">
                <div>
                    <div>
                        <span class="sg-home-editorial-badge">OFFLINE STORE · СЕМЕЙ</span>
                        <h3>О магазине Soft Grunge</h3>
                    </div>
                    <i data-lucide="arrow-right"></i>
                </div>
            </a>
        </div>
    </section>

    @if($banners->isNotEmpty())
        <section class="sg-home-links" aria-label="Подборки Soft Grunge">
            @foreach($banners as $banner)
                <a href="{{ $banner->link }}" class="sg-panel sg-home-store">
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" loading="lazy" style="width:100%;height:100%;position:absolute;inset:0;object-fit:cover;">
                    <div>
                        <div>
                            <span class="sg-home-eyebrow">PROMO</span>
                            <h3>{{ $banner->title }}</h3>
                        </div>
                        <i data-lucide="arrow-right"></i>
                    </div>
                </a>
            @endforeach
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
(() => {
    const slides = [
        {
            eyebrow: 'НОВАЯ КОЛЛЕКЦИЯ',
            top: 'WINTER',
            bottom: 'DROP',
            sub: 'КУРТКИ / ХУДИ / ОБУВЬ / АКСЕССУАРЫ',
            cta: 'ПЕРЕЙТИ В КОЛЛЕКЦИЮ',
            href: '{{ route('catalog', ['new' => 1]) }}',
            img: '/soft-grunge/hero-winter-drop.webp',
            pos: 'center 25%',
        },
        {
            eyebrow: 'FLAT-LAY STUDIO · СЕТЫ',
            top: 'КОНСТРУКТОР',
            bottom: 'СЕТОВ 2.0',
            sub: 'ВЕРХ / НИЗ / ОБУВЬ / АКСЕССУАРЫ',
            cta: 'СОБРАТЬ ОБРАЗ',
            href: '{{ route('compose') }}',
            img: '/soft-grunge/angel.webp',
            pos: '51% 40%',
        },
        {
            eyebrow: 'ШОУРУМ · СЕМЕЙ, КАЗАХСТАН',
            top: 'SOFT GRUNGE',
            bottom: 'CLUB 5%',
            sub: 'НАЛИЧНЫЕ / KASPI QR / РАССРОЧКА',
            cta: 'СМОТРЕТЬ КАТАЛОГ',
            href: '{{ route('catalog') }}',
            img: '/soft-grunge/store.webp',
            pos: 'center center',
        },
    ];
    let idx = 0;
    function render(next) {
        idx = (next + slides.length) % slides.length;
        const s = slides[idx];
        document.getElementById('sg-hero-eyebrow').textContent = s.eyebrow;
        document.getElementById('sg-hero-top').textContent = s.top;
        document.getElementById('sg-hero-bottom').textContent = s.bottom;
        document.getElementById('sg-hero-sub').textContent = s.sub;
        document.getElementById('sg-hero-cta-text').textContent = s.cta;
        document.getElementById('sg-hero-cta').setAttribute('href', s.href);
        const img = document.getElementById('sg-hero-img');
        img.src = s.img;
        img.style.objectPosition = s.pos;
        document.querySelectorAll('.sg-hero-dot').forEach((d, i) => {
            d.setAttribute('aria-selected', i === idx ? 'true' : 'false');
        });
    }
    document.querySelectorAll('[data-hero-step]').forEach((b) => {
        b.addEventListener('click', () => render(idx + Number(b.getAttribute('data-hero-step'))));
    });
    document.querySelectorAll('[data-hero-idx]').forEach((b) => {
        b.addEventListener('click', () => render(Number(b.getAttribute('data-hero-idx'))));
    });
})();
</script>
@endpush
