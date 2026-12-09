@props(['product', 'catalogSizes' => null])

@php
$photo = $product->primaryPhoto();
$badge = $product->badge();
$title = $product->title();
$oldPrice = $product->formattedOldPrice();
$discount = $product->discountPercent();
@endphp

<article class="sg-product-card">
    <div class="sg-photo sg-card-photo">
        <a href="{{ route('product.show', $product->id) }}" aria-label="{{ $title }}">
            @if($photo)
                <img src="{{ $photo }}" alt="{{ $title }}" loading="lazy" style="width:100%;height:100%;position:absolute;inset:0;">
            @else
                <i data-lucide="image-off"></i>
            @endif
        </a>
        @if($badge && $catalogSizes === null)
            <span class="sg-badge">{{ $badge }}</span>
        @endif
        <button type="button" class="sg-favorite" data-sg-fav="{{ $product->id }}" aria-pressed="false" aria-label="В избранное">
            <i data-lucide="heart" style="width:19px;height:19px;"></i>
        </button>
    </div>

    <a href="{{ route('product.show', $product->id) }}" class="sg-product-title">{{ $title }}</a>

    @if($catalogSizes !== null)
        <div class="sg-catalog-price">
            <div class="sg-price">
                {{ $product->formattedPrice() }}
                @if($oldPrice)
                    <del>{{ $oldPrice }}</del>
                @endif
            </div>
            @if($badge)
                <div class="sg-catalog-badges">
                    <span>{{ $badge }}</span>
                    @if($product->is_new && $discount > 0 && $product->total_stock > 0)
                        <span>NEW</span>
                    @endif
                </div>
            @endif
        </div>
        @if(count($catalogSizes) > 0)
            <ul class="sg-catalog-card-sizes" aria-label="Размеры в наличии">
                @foreach($catalogSizes as $sz)
                    <li>{{ $sz }}</li>
                @endforeach
            </ul>
        @endif
    @else
        <div class="sg-price">
            {{ $product->formattedPrice() }}
            @if($oldPrice)
                <del>{{ $oldPrice }}</del>
            @endif
        </div>
    @endif
</article>
