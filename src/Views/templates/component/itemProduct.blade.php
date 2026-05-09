<div class="product">
    <div class="pic-product">
        <a class="scale-img img block aspect-[100/100]" href="{{ url('slugweb', ['slug' => $product['slugvi']]) }}" title="{{ $product['namevi'] }}">
            <img width="448" height="448" class="lazy" onerror="this.src='{{ thumbs('thumbs/448x448x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('product', '448x448x1', $product['photo'], 'watermarks') }}" alt="{{ $product['namevi'] }}">
        </a>
    </div>
    <div class="info-pro">
        <h3 class="mb-0">
            <a class="name-product text-split text-decoration-none hover-a" href="{{ url('slugweb', ['slug' => $product['slugvi']]) }}" title="{{ $product['namevi'] }}">{{ $product['namevi'] }}</a>
        </h3>
        <p class="price-product">

            @if (empty($product->sale_price))
            @if (empty($product->regular_price))
            <span class="price-new">Liên hệ</span>
            @else
            <span class="price-new">{{ Func::formatMoney($product->regular_price) }}</span>
            @endif
            @else
            <span class="price-new">{{ Func::formatMoney($product->sale_price) }}</span>
            <span class="price-old">{{ Func::formatMoney($product->regular_price) }}</span>

            <span class="price-per">-{{ $product['discount'] }}%</span>
            @endif
        </p>

    </div>
</div>


{{-- <p class="price-product">

        @if (empty($product->sale_price))
            @if (empty($product->regular_price))
                <span class="price-new">Liên hệ</span>
            @else
                <span class="price-new">{{ Func::formatMoney($product->regular_price) }}</span>
@endif
@else
<span class="price-old">{{ Func::formatMoney($product->regular_price) }}</span>
<span class="price-new">{{ Func::formatMoney($product->sale_price) }}</span>
<span class="price-per">(-{{ $product->discount }}%)</span>
@endif
</p> --}}
