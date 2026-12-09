<form method="GET" action="{{ route('catalog') }}" class="sg-dialog-inner">
    <div class="sg-filter-heading">
        <h2 @if(!empty($headingId)) id="{{ $headingId }}" @endif>Фильтры</h2>
        <a href="{{ route('catalog') }}" style="font-size:0.85rem;color:#b8b8b8;">Сбросить</a>
    </div>

    @if($q)<input type="hidden" name="q" value="{{ $q }}">@endif
    @if($isNew)<input type="hidden" name="new" value="1">@endif
    @if($isSale)<input type="hidden" name="sale" value="1">@endif

    <details class="sg-filter-section" open>
        <summary>Категория <i data-lucide="chevron-down" style="width:16px;height:16px;"></i></summary>
        @foreach([['' => 'Все'], ['clothes' => 'Одежда'], ['shoes' => 'Обувь'], ['accessories' => 'Аксессуары'], ['outerwear' => 'Верхняя одежда'], ['hoodies' => 'Худи и свитшоты'], ['bottom' => 'Брюки и джинсы']] as $opt)
            @foreach($opt as $val => $lbl)
                <label class="sg-filter-option">
                    <input type="radio" name="category" value="{{ $val }}" @checked($category === $val)>
                    {{ $lbl }}
                </label>
            @endforeach
        @endforeach
    </details>

    @if(count($availableSizes) > 0)
        <details class="sg-filter-section" open>
            <summary>Размер <i data-lucide="chevron-down" style="width:16px;height:16px;"></i></summary>
            <div class="sg-filter-sizes">
                @foreach($availableSizes as $sz)
                    <label class="sg-size" style="cursor:pointer;@if($size === $sz) background:#fff;color:#000;border-color:#fff;font-weight:750; @endif">
                        <input type="radio" name="size" value="{{ $sz }}" @checked($size === $sz) style="display:none;" onchange="this.form.submit()">
                        {{ $sz }}
                    </label>
                @endforeach
            </div>
        </details>
    @endif

    <details class="sg-filter-section" open>
        <summary>Цена, ₸ <i data-lucide="chevron-down" style="width:16px;height:16px;"></i></summary>
        <div class="sg-filter-prices">
            <label>
                <span class="sr-only">От</span>
                <input type="number" name="min" value="{{ $min }}" placeholder="От" class="sg-input" style="width:100%;padding:7px;background:#111;border:1px solid #414141;border-radius:7px;color:#fff;">
            </label>
            <label>
                <span class="sr-only">До</span>
                <input type="number" name="max" value="{{ $max }}" placeholder="До" class="sg-input" style="width:100%;padding:7px;background:#111;border:1px solid #414141;border-radius:7px;color:#fff;">
            </label>
        </div>
    </details>

    <details class="sg-filter-section" open>
        <summary>Наличие <i data-lucide="chevron-down" style="width:16px;height:16px;"></i></summary>
        @foreach(['in' => 'В наличии', 'all' => 'Все товары', 'out' => 'Нет в наличии'] as $val => $lbl)
            <label class="sg-filter-option">
                <input type="radio" name="stock" value="{{ $val }}" @checked($stock === $val)>
                {{ $lbl }}
            </label>
        @endforeach
    </details>

    <div class="sg-filter-footer">
        <button class="sg-button sg-wide" type="submit">Показать товары</button>
    </div>
</form>
