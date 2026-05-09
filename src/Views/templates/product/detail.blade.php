@extends('layout')
@section('content')
<section x-data>
    <div class="wrap-main wrap-content padding-top-bottom">
        <div>
            <div class="grid-pro-detail d-flex flex-wrap justify-content-between align-items-start">
                <div class="left-pro-detail">
                    <div class="overflow-hidden">
                        <a id="Zoom-1" class="MagicZoom" data-options="zoomMode: true; hint: off; rightClick: true; selectorTrigger: click; expandCaption: false; history: false;" href="{{ assets_photo('product', '', $rowDetail['photo']) }}" title="{{ $rowDetail['namevi'] }}">
                            <img class="" onerror="this.src='{{ thumbs('thumbs/448x448x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '448x448x1', $rowDetail['photo'], 'watermarks') }}" alt="{{ $rowDetail['namevi'] }}">
                        </a>
                    </div>

                    <div class="album-product my-2 mt-3">
                        <div class="slick in-page" data-dots="0" data-infinite="0" data-arrows="0" data-autoplay="1" data-slidesDefault="5:1" data-lg-items='4:1' data-md-items='4:1' data-sm-items='4:1' data-xs-items="4:1" data-vertical="0">
                            <a class="thumb-pro-detail border-[1px] rounded-[8px]  mx-2" data-zoom-id="Zoom-1" href="{{ assets_photo('product', '', $rowDetail['photo']) }}" title="{{ $rowDetail['namevi'] }}">
                                <img class=" !mb-0 !pb-0 !border-0" onerror="this.src='{{ thumbs('thumbs/448x448x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '448x448x1', $rowDetail['photo'], 'watermarks') }}" alt="{{ $rowDetail['namevi'] }}">
                            </a>
                            @foreach ($rowDetailPhoto as $v)
                            <a class="thumb-pro-detail border-[1px] rounded-[8px]  mx-2" data-zoom-id="Zoom-1" href="{{ assets_photo('product', '', $v['photo']) }}" title="{{ $rowDetail['namevi'] }}">
                                <img class=" !mb-0 !pb-0 !border-0" onerror="this.src='{{ thumbs('thumbs/448x448x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '448x448x1', $v['photo'], 'watermarks') }}" alt="{{ $rowDetail['namevi'] }}"></a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="right-pro-detail">
                    <h1 class="title-pro-detail mb-2"><?= $rowDetail['name' . $lang] ?></h1>

                    <div class="social-plugin w-clear">
                        @component('component.share')
                        @endcomponent
                    </div>

                    <ul class="attr-pro-detail">
                        <li>
                            <label class="attr-label-pro-detail">Lượt xem: </label>
                            <div class="attr-content-pro-detail">{{ $rowDetail['view'] }}</div>
                        </li>
                        <li>
                            <label class="attr-label-pro-detail">Giá:</label>
                            <div class="attr-content-pro-detail">
                                @if ($rowDetail['sale_price'])
                                <span class="price-new-pro-detail">{{ Func::formatMoney($rowDetail['sale_price']) }}</span>
                                <span class="price-old-pro-detail">{{ Func::formatMoney($rowDetail['regular_price']) }}</span>
                                @else
                                <span class="price-new-pro-detail">{{ $rowDetail['regular_price'] ? Func::formatMoney($rowDetail['regular_price']) : 'Liên hệ' }}</span>
                                @endif
                            </div>
                        </li>

                        @if (!empty($rowDetail['link']))
                        <div class="linkmuahang">
                            <a rel=”nofollow” target="_blank" href="{{ $rowDetail['link'] }}" class="hvr-float-shadow">

                                Mua ngay
                            </a>
                        </div>
                        @endif
                    </ul>
                    <div class="desc-pro-detail content-text">{!! Func::decodeHtmlChars($rowDetail['desc' . $lang]) !!}</div>


                </div>
            </div>


        </div>
        <div class="row row-pro">
            <div class="pro-left col-lg-3">
                <div class="spbanchay-w">
                    <div class="title-probc">bán chạy</div>
                    @php $arrProductBC = array_chunk($ProductBC->toArray(), 3); @endphp
                    <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:1|margin:10" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="0" data-touchdrag="1" data-smartspeed="800" data-autoplayspeed="800" data-autoplaytimeout="5000" data-dots="0" data-nav="1" data-navcontainer=".control-banchay">
                        @foreach ($arrProductBC as $chunk)
                        <div>
                            @foreach ($chunk as $v)
                            <div class="item-spbc d-flex align-items-center">
                                <div class="img-spbc ">
                                    <a class="text-decoration-none scale-img aspect-[100/100]" href="{{ url('slugweb', ['slug' => $v['slugvi']]) }}" title="{{ $v['namevi'] }}">
                                        <img width="80" height="80" onerror="this.src='{{ thumbs('thumbs/80x80x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '80x80x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                                    </a>
                                </div>
                                <div class="info-spbc">
                                    <h3 class="mb-0">
                                        <a class="name-spbc text-split hover-b text-decoration-none" href="{{ url('slugweb', ['slug' => $v['slugvi']]) }}">
                                            {{ $v['namevi'] }}
                                        </a>
                                    </h3>
                                    <p class="price-product">

                                        @if (empty($v['sale_price']))
                                        @if (empty($v['regular_price']))
                                        <span class="price-new">Liên hệ</span>
                                        @else
                                        <span class="price-new">{{ Func::formatMoney($v['regular_price']) }}</span>
                                        @endif
                                        @else
                                        <span class="price-new">{{ Func::formatMoney($v['sale_price']) }}</span>
                                        <span class="price-old">{{ Func::formatMoney($v['regular_price']) }}</span>

                                        <span class="price-per">-{{ $v['discount'] }}%</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                    <div class="control-banchay control-owl transition"></div>
                </div>
                <div class="banner">
                    <a class="d-inline-block" href="" title="{{ $setting->namevi }}">
                        <img width="290" height="777" src="{{ assets_photo('photo', '290x777x1', $banner->photo, 'thumbs') }}" alt="{{ $setting->namevi }}">
                    </a>
                </div>
            </div>
            <div class="pro-right col-lg-9">
                <div class="tabs-pro-detail">
                    <ul class="nav nav-tabs" id="tabsProDetail" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="info-pro-detail-tab" data-bs-toggle="tab" href="#info-pro-detail" role="tab">Thông tin chi tiết</a>
                        </li>

                    </ul>
                    <div class="tab-content pt-4 pb-4" id="tabsProDetailContent">
                        <div class="tab-pane fade show active" id="info-pro-detail" role="tabpanel">
                            <div class="content-text">{!! Func::decodeHtmlChars($rowDetail['contentvi']) !!}</div>

                        </div>

                    </div>
                </div>

                @if (!empty($product))
                <div class="title-main mt-5"><span>Sản phẩm khác</span></div>
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:5,screen:425|items:2|margin:5,screen:575|items:3|margin:5,screen:767|items:3|margin:5,screen:991|items:4|margin:10,screen:1199|items:4|margin:28" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="800" data-autoplayspeed="800" data-autoplaytimeout="5000" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($product as $v)
                    <div class="col-slick px-[5px]">
                        @component('component.itemProduct', ['product' => $v])
                        @endcomponent
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@component('component.detailProduct', [
'rowDetail' => $rowDetail ?? [],
'rowDetailPhoto' => $rowDetailPhoto ?? [],
'rowDetailPhoto1' => $rowDetailPhoto1 ?? []
])
@endcomponent
@endsection

@push('styles')
<link rel="stylesheet" href="@asset('assets/magiczoomplus/magiczoomplus.css')">
@endpush
@push('scripts')
<script src="@asset('assets/magiczoomplus/magiczoomplus.js')"></script>
@endpush

{{--
  <div class="cart-pro-detail">
      <div class="attr-content-pro-detail d-block">
          <div class="quantity-pro-detail">
              <span class="quantity-minus-pro-detail">-</span>
              <input type="text" class="qty-pro !outline-none !shadow-none !ring-0" min="1" value="1" readonly="">
              <span class="quantity-plus-pro-detail">+</span>
          </div>
      </div>
      <a class="transition addcart text-decoration-none addnow hvr-float-shadow" data-id="{{ $rowDetail['id'] }}" data-action="addnow">Thêm vào giỏ hàng</a>
</div>
<div class="cart-pro-detail">
    <a class="transition flex-1 addcart text-decoration-none buynow" data-id="{{ $rowDetail['id'] }}" data-action="buynow">
        <span>Mua ngay</span>
        <span>Gọi điện xác nhận và giao hàng tận nơi</span>
    </a>
</div>
<li>
    <label class="attr-label-pro-detail">Giá:</label>
    <div class="attr-content-pro-detail">
        @if ($rowDetail['sale_price'])
        <span class="price-new-pro-detail">{{ Func::formatMoney($rowDetail['sale_price']) }}</span>
        <span class="price-old-pro-detail">{{ Func::formatMoney($rowDetail['regular_price']) }}</span>
        @else
        <span class="price-new-pro-detail">{{ $rowDetail['regular_price'] ? Func::formatMoney($rowDetail['regular_price']) : 'Liên hệ' }}</span>
        @endif
    </div>
</li> --}}
