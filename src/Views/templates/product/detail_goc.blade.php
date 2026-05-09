@extends('layout')
@section('content')
<section x-data>
    <div class="wrap-main my-[20px] mx-auto max-w-[1200px] w-[calc(100%_-_20px)]">
        <div class="title-detail">
            <h1>{{ $rowDetail['namevi'] }}</h1>
        </div>
        <div class="grid-pro-detail">
            <div class="left-pro-detail">
                <div class="slick_photo1  overflow-hidden">
                    <a id="Zoom-1" class="MagicZoom" data-options="zoomMode: true; hint: off; rightClick: true; selectorTrigger: click; expandCaption: false; history: false;" href="{{ assets_photo('product', '', $rowDetail['photo']) }}" title="{{ $rowDetail['namevi'] }}">
                        <img class="" onerror="this.src='{{ thumbs('thumbs/710x440x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '710x440x1', $rowDetail['photo'], 'thumbs') }}" alt="{{ $rowDetail['namevi'] }}">
                    </a>
                </div>
                <div class="album-product my-2 mt-3">
                    <div class="slick in-page" data-dots="0" data-infinite="0" data-arrows="0" data-autoplay='0' data-slidesDefault="4:1" data-lg-items='4:1' data-md-items='4:1' data-sm-items='4:1' data-xs-items="4:1" data-vertical="0">
                        <a class="thumb-pro-detail border-[1px] rounded-[8px]  mx-2" data-zoom-id="Zoom-1" href="{{ assets_photo('product', '', $rowDetail['photo']) }}" title="{{ $rowDetail['namevi'] }}" data-image="{{ assets_photo('product', '710x440x1', $rowDetail['photo'], 'thumbs') }}"><img class=" !mb-0 !pb-0 !border-0" onerror="this.src='{{ thumbs('thumbs/710x440x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '710x440x1', $rowDetail['photo'], 'thumbs') }}" alt="{{ $rowDetail['namevi'] }}"></a>
                        @foreach ($rowDetailPhoto as $v)
                        <a class="thumb-pro-detail border-[1px] rounded-[8px]  mx-2" data-zoom-id="Zoom-1" href="{{ assets_photo('product', '', $v['photo']) }}" title="{{ $rowDetail['namevi'] }}" data-image="{{ assets_photo('product', '710x440x1', $v['photo'], 'thumbs') }}"><img class=" !mb-0 !pb-0 !border-0" onerror="this.src='{{ thumbs('thumbs/710x440x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '710x440x1', $v['photo'], 'thumbs') }}" alt="{{ $rowDetail['namevi'] }}"></a>
                        @endforeach
                    </div>
                </div>


                <ul class="nav ul-actions" role="tablist">
                    @if ($rowDetailPhoto->isNotEmpty())
                    <li id="tab-gallery-title" @click="$dispatch('showts', {type:'tab1'})" class="cursor-pointer tab has-icon active" role="presentation">
                        <a class="box__tabr" role="tab" aria-selected="true" aria-controls="tab-gallery-product">
                            <i class="icon-action icon-dnb"></i>
                        </a>
                        <p>Điểm nổi bật</p>
                    </li>
                    @endif
                    @if ($rowDetailPhoto1->isNotEmpty())
                    <li id="tab-den-title" @click="$dispatch('showts', {type:'tab2'})" class="cursor-pointer tab has-icon" role="presentation">
                        <a role="tab" aria-selected="false" aria-controls="tab-den-product" tabindex="-1" class="box__tabr">
                            <img class="" onerror="this.src='{{ thumbs('thumbs/70x43x2/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '70x43x2', $rowDetail['photo'], 'thumbs') }}" alt="{{ $rowDetail['namevi'] }}">
                        </a>
                        <p>Đen</p>
                    </li>
                    @endif
                    <div class="cursor-pointer" @click="$dispatch('showts', {type:'tab3'})">
                        <a class="box__tabr single-btn-lightbox">
                            <i class="icon-action icon-tskt"></i>
                        </a>
                        <p>Thông số kỹ thuật</p>
                    </div>
                    <div class="cursor-pointer" @click="$dispatch('showts', {type:'tab4'})">
                        <a class="box__tabr single-btn-lightbox">
                            <i class="icon-action icon-ttsp"></i>
                        </a>
                        <p>Thông tin sản phẩm</p>
                    </div>
                </ul>

                <div class="policy_intuitive my-3">
                    <div class="policy">
                        <ul class="policy__list">
                            @foreach ($rowNews->where('type', 'ho-tro-san-pham') as $value)
                            <li>
                                <div class="iconl">
                                    <img class="w-full rounded-[10px]" onerror="this.src='{{ thumbs('thumbs/32x32x1/assets/images/noimage.png') }}';" src="{{ assets_photo('news', '32x32x1', $value['photo'], 'thumbs') }}" alt="{{ $value['namevi'] }}">
                                </div>
                                <div>{!! Func::decodeHtmlChars($value['contentvi']) !!}</div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="baonoidung chitietsanpham mt-4" x-data="{ expanded: false }">
                    <div class="info_nd content_down" x-show="expanded" x-collapse.min.100px>
                        {!! Func::decodeHtmlChars($rowDetail['contentvi']) !!}
                    </div>
                    <button type="button" @click="expanded = ! expanded" class="mx-auto block active:!bg-[#5172fd] active:!border-[#5172fd] active:!text-white mt-4 mb-4 !border-[1px] border-solid border-gray-400 bg-white text-black !shadow-none !ring-0 !outline-none rounded-[50px] px-[15px] py-[7px]">
                        <span x-text="(!expanded)?'Xem thêm':'Thu gọn'" class="font-medium"></span>
                    </button>
                </div>

                <div class="py-3">
                    @component('component.comment.comment', ['rowDetail' => $rowDetail])
                    @endcomponent
                </div>

            </div>

            <div class="right-pro-detail">

                @if (!empty($listProperties))
                @foreach ($listProperties as $key => $list)
                @if (count($list[1]) > 0)
                <div class="grid-properties mb-4">
                    @foreach ($list[1] as $key => $value)
                    <span class="properties {{ $key == 0 ? 'active' : '' }}" data-product="{{ $rowDetail['id'] }}" data-id="{{ $value['id'] }}" data-list="{{ $list[0]['id'] }}">{{ $value['namevi'] }}</span>
                    @endforeach
                </div>
                @endif
                @endforeach
                @endif

                <div class="text-center flex">
                    <div class="comment-star">
                        <i class="far fa-star"></i>
                        <i class="far fa-star"></i>
                        <i class="far fa-star"></i>
                        <i class="far fa-star"></i>
                        <i class="far fa-star"></i>
                        <span style="width: {{ Comment::avgStar($rowDetail['id'], $rowDetail['type']) }}%">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </span>
                    </div>
                    <div class="comment-count"><a>({{ $countComment }} đánh giá)</a></div>
                </div>

                <ul class="attr-pro-detail">
                    <li class="flex mb-2 items-baseline">
                        <label class="attr-label-pro-detail font-medium mr-[5px]">Giá:</label>
                        <div class="attr-content-pro-detail">
                            @if ($rowDetail['sale_price'])
                            <span class="price-new-pro-detail">{{ Func::formatMoney($rowDetail['sale_price']) }}</span>
                            <span class="price-old-pro-detail">{{ Func::formatMoney($rowDetail['regular_price']) }}</span>
                            @else
                            <span class="price-new-pro-detail">{{ $rowDetail['regular_price'] ? Func::formatMoney($rowDetail['regular_price']) : 'Liên hệ' }}</span>
                            @endif
                        </div>
                    </li>
                </ul>
                @if($rowNews->where('type', 'khuyen-mai-san-pham')->isNotEmpty())
                <div class="block__promo">
                    <div class="pr-top">
                        {!! Func::decodeHtmlChars($rowDetail['promotionvi']) !!}
                    </div>
                    <div class="pr-content">
                        <div class="pr-item">
                            <ul class="promoadd__list">
                                @foreach ($rowNews->where('type', 'khuyen-mai-san-pham') as $value)
                                <li>
                                    <p><?= $value['namevi'] ?></p>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif
                <div class="cart-pro-detail">
                    <div class="attr-content-pro-detail d-block">
                        <div class="quantity-pro-detail">
                            <span class="quantity-minus-pro-detail">-</span>
                            <input type="text" class="qty-pro !outline-none !shadow-none !ring-0" min="1" value="1" readonly="">
                            <span class="quantity-plus-pro-detail">+</span>
                        </div>
                    </div>
                    <a class="transition addcart text-decoration-none addnow" data-id="{{ $rowDetail['id'] }}" data-action="addnow">Thêm vào giỏ hàng</a>
                </div>
                <div class="cart-pro-detail">
                    <a class="transition flex-1 addcart text-decoration-none buynow" data-id="{{ $rowDetail['id'] }}" data-action="buynow">
                        <span>Mua ngay</span>
                        <span>Gọi điện xác nhận và giao hàng tận nơi</span>
                    </a>
                </div>

                @if($rowNews->where('type', 'uu-dai-san-pham')->isNotEmpty())
                <div class="block__promo">
                    <div class="pr-top">
                        {!! Func::decodeHtmlChars($rowDetail['incentivesvi']) !!}
                    </div>
                    <div class="pr-content">
                        <div class="pr-item">
                            <ul class="promoadd__list">
                                @foreach ($rowNews->where('type', 'uu-dai-san-pham') as $value)
                                <li>
                                    <p><?= $value['namevi'] ?></p>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>

        @if (!empty($product))
        <div class="title-main mt-[40px]"><span>Sản phẩm tương tự</span></div>
        <div class="row-prod-flt -mx-[5px]">
            <div class="slick in-page" data-dots="0" data-infinite="0" data-arrows="0" data-autoplay='1' data-slidesDefault="4:1" data-lg-items='4:1' data-md-items='4:1' data-sm-items='4:1' data-xs-items="4:1" data-vertical="0">
                @foreach ($product as $v)
                <div class="col-slick px-[5px]">
                    @component('component.itemProduct', ['product' => $v])
                    @endcomponent
                </div>
                @endforeach
            </div>
        </div>
        @endif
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
