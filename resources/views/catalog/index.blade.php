@extends('layouts.app')

@section('title', 'Каталог — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen sg-catalog">
    <nav class="sg-catalog-breadcrumbs" aria-label="Навигация">
        <a href="{{ route('home') }}"><i data-lucide="house" style="width:14px;height:14px;"></i></a>
        <i data-lucide="chevron-right" style="width:14px;height:14px;"></i>
        <span>Каталог</span>
    </nav>
    <h1>Каталог</h1>

    <div class="sg-catalog-pills" role="navigation" aria-label="Быстрые подборки">
        <a class="sg-pill" href="{{ route('catalog', ['new' => 1]) }}" @if($isNew) aria-current="true" @endif>Новинки</a>
        <a class="sg-pill" href="{{ route('catalog') }}" @if(!$isNew && !$isSale && $category === '') aria-current="true" @endif>Все товары</a>
        <a class="sg-pill" href="{{ route('catalog', ['sale' => 1]) }}" @if($isSale) aria-current="true" @endif>Скидки</a>
    </div>

    <div class="sg-catalog-categories" aria-label="Категории">
        @foreach($categories as $cat)
            <a class="sg-category" href="{{ route('catalog', ['category' => $cat['value']]) }}" @if($category === $cat['value']) aria-current="true" @endif>
                <img src="{{ $cat['image'] }}" alt="" loading="lazy" style="width:100%;height:100%;position:absolute;inset:0;">
                <span>{{ $cat['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="sg-catalog-tools">
        <form class="sg-search" role="search" method="GET" action="{{ route('catalog') }}">
            @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
            @if($stock !== 'in')<input type="hidden" name="stock" value="{{ $stock }}">@endif
            <button class="sg-icon" aria-label="Найти товары">
                <i data-lucide="search" style="width:18px;height:18px;"></i>
            </button>
            <input type="search" name="q" value="{{ $q }}" aria-label="Поиск товаров" placeholder="Поиск по названию, артикулу…" @if(request()->query('search') === '1') autofocus @endif>
        </form>

        <div class="sg-catalog-toolbar">
            <p class="sg-catalog-total">Найдено товаров: {{ $total }}</p>
            <button class="sg-button sg-outline sg-filter-trigger" type="button" id="sg-open-filters">
                <i data-lucide="sliders-horizontal" style="width:17px;height:17px;"></i> Фильтры
            </button>
            <form method="GET" action="{{ route('catalog') }}" class="sg-catalog-sort">
                @foreach(request()->except(['sort', 'page']) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <label>
                    <span class="sr-only">Сортировка</span>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="latest" @selected($sort === 'latest')>По новизне</option>
                        <option value="price-asc" @selected($sort === 'price-asc')>Сначала дешевле</option>
                        <option value="price-desc" @selected($sort === 'price-desc')>Сначала дороже</option>
                    </select>
                    <i data-lucide="chevron-down" style="width:15px;height:15px;"></i>
                </label>
            </form>
        </div>
    </div>

    <aside class="sg-catalog-sidebar" aria-label="Фильтры">
        @include('catalog._filter-form')
    </aside>

    <dialog class="sg-dialog sg-catalog-dialog" id="sg-filter-dialog" aria-labelledby="sg-filter-heading">
        @include('catalog._filter-form', ['headingId' => 'sg-filter-heading'])
    </dialog>

    @if($products->isEmpty())
        <x-empty-state type="search" />
    @else
        <div class="sg-product-grid">
            @foreach($products as $product)
                <x-product-card :product="$product" :catalog-sizes="$product->availableSizeLabels()" />
            @endforeach
        </div>

        @if($totalPages > 1)
            <nav class="sg-pagination" aria-label="Страницы">
                @for($p = 1; $p <= $totalPages; $p++)
                    <a class="sg-pill" href="{{ route('catalog', array_merge(request()->query(), ['page' => $p])) }}" @if($p === $page) aria-current="true" @endif>{{ $p }}</a>
                @endfor
            </nav>
        @endif
    @endif
</section>
@endsection

@push('scripts')
<script>
(() => {
    const dlg = document.getElementById('sg-filter-dialog');
    const btn = document.getElementById('sg-open-filters');
    if (dlg && btn) {
        btn.addEventListener('click', () => dlg.showModal());
        dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
    }
})();
</script>
@endpush
