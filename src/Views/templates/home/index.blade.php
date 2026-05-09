@extends('layout')
@section('content')

<div class="w-home">

    @if ($TChi->isNotEmpty())
    <div class="wrap-vsc padding-top-bottom">
        <div class="wrap-content">
            <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:1|margin:10,screen:425|items:1|margin:10,screen:575|items:1|margin:10,screen:767|items:2|margin:10,screen:991|items:2|margin:10,screen:1199|items:3|margin:10" data-rewind="1" data-autoplay="0" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                @foreach ($TChi as $k => $v)
                <div class="box-tieuchi">
                    <div class="tieuchi-item">
                        <div class="pic-tieuchi">
                            <img src="assets/images/t{{ $k + 1 }}.png" alt="{{ $v['namevi'] }}">
                        </div>
                        <h3 class="name-tieuchi text-split">
                            {{ $v['namevi'] }}
                        </h3>
                        <div class="desc-tieuchi text-split">
                            {{ $v['descvi'] }}
                        </div>
                    </div>
                </div>
                @if ($k == 2)
                @break
                @endif
                @endforeach
            </div>
        </div>
    </div>
    @endif

    @if ($ProductHot->isNotEmpty())
    <div class="wrap-product">
        <div class="wrap-content">
            <div class="title-main">
                <h2 class="mb-0">
                    sản phẩm bán chạy
                </h2>
            </div>
            <div class="index-product">
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:2|margin:10,screen:767|items:4|margin:10,screen:991|items:4|margin:10,screen:1199|items:5|margin:20" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($ProductHot as $k => $v)
                    @component('component.itemProduct', ['product' => $v])
                    @endcomponent
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if ($listProduct->isNotEmpty())
    <div class="wrap-product_list padding-top-bottom">
        <div class="wrap-content">
            <div class="title-main">
                <h2 class="mb-0">
                    chọn sách nào cho con?
                </h2>
            </div>
            <div class="info-product">
                <div class="d-title-product-list-cat tab ">
                    @foreach ($listProduct as $vlist)
                    <button class="tablinks active" onclick="openCity(event, '{{ $vlist['id'] }}')" id="defaultOpen">
                        <div class="pic-prolist">
                            <img width="109" height="98" class="lazy" onerror="this.src='{{ thumbs('thumbs/109x98x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('product', '109x98x1', $vlist['photo'], 'thumbs') }}" alt="{{ $vlist['namevi'] }}">
                        </div>
                        <div class="name-prolist">
                            {{ $vlist['namevi'] }}
                        </div>
                    </button>
                    @endforeach
                </div>
                @foreach ($listProduct as $klist => $vlist)
                <div class="tabcontent" id="{{ $vlist['id'] }}">
                    <div class="prolist-content">
                        <div class="d-product-list list-product-hot">
                            <div class="nameppro-list-cat">
                                <span class="sst-pro">
                                    0{{ $klist + 1 }}
                                </span>
                                {{ $vlist['namevi'] }}
                            </div>

                            @forelse ($vlist->getCategoryCats as $vcat)
                            <a class="text-decoration-none text-split" data-list="{{ $vlist->id }}" data-cat="{{ $vcat->id }}" data-url="{{ url('load-product-list-cat') }}">
                                <img width="24" height="23" src="assets/images/g.png" alt=" {{ $vlist['namevi'] }}">
                                {{ $vcat->namevi }}
                            </a>
                            @empty
                            @endforelse
                            <a class="text-decoration-none active" data-list="{{ $vlist->id ?? 0 }}" data-cat="0" data-url="{{ url('load-product-list-cat') }}">
                                <img width="24" height="23" src="assets/images/g.png" alt=" {{ $vlist['namevi'] }}">
                                Xem tất cả
                            </a>

                        </div>
                        <div class="prolist-content-right">
                            <div class="paging-product-list-cat mb-2 paging-product-list-cat-{{ $vlist['id'] }}"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif


    @if ($SuKien->isNotEmpty())
    <div class="wrap-sukien">
        <div class="wrap-content">
            <div class="title-main">
                <h2 class="mb-0">
                    tổ chức sự kiện
                </h2>
            </div>
            <div class="box-service">
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:2|margin:10,screen:767|items:3|margin:10,screen:991|items:3|margin:10,screen:1199|items:3|margin:22" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($SuKien as $k => $v)
                    @component('component.itemService', ['news' => $v])
                    @endcomponent
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if ($bannerqc->isNotEmpty())
    <div class="wrap-banner padding-top-bottom">
        <div class="wrap-content ">
            <div class="banner-index">
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:2|margin:10,screen:767|items:3|margin:10,screen:991|items:3|margin:10,screen:1199|items:3|margin:22" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($bannerqc as $v)
                    <div class="box-banner">
                        <a class="scale-img img" href="{{ $v->link  }}" rel=”nofollow” target="_blank" title="{{ $v['namevi'] }}">
                            <img class="w-100 lazy " width="420" height="220" onerror="this.src='{{ thumbs('thumbs/420x220x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('photo', '420x220x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif


    @if ($TinTuc->isNotEmpty())
    <div class="wrap-newsnb padding-top-bottom">
        <div class="wrap-content">
            <div class="title-main">
                <h2 class="mb-0">
                    tin tức
                </h2>
            </div>
            <div class="index-newsnb">
                @php
                $arrThumb = array('bg_tt0', 'bg_tt1', 'bg_tt2', 'bg_tt3');
                @endphp
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:2|margin:10,screen:767|items:3|margin:10,screen:991|items:3|margin:10,screen:1199|items:4|margin:34" data-rewind="1" data-autoplay="0" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @php $arrTinTuc = array_chunk($TinTuc->toArray(), 4); @endphp
                    @foreach($arrTinTuc as $kchunk => $chunk)
                    @foreach($chunk as $k => $v)
                    @php
                    $arrItemsClass = array('all_ab0', 'all_ab1', 'all_ab2', 'all_ab3');
                    @endphp
                    <div class="item-tintuc {{ $arrItemsClass[$k] }}">
                        <div class="img-tintuc ">
                            <a class="text-decoration-none scale-img aspect-[200/300]" href="{{ url('slugweb', ['slug' => $v['slugvi']]) }}" title="{{ $v['namevi'] }}">
                                <img width="300" height="360" class="lazy w-100" onerror="this.src='{{ thumbs('thumbs/300x360x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('news', '300x360x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                            </a>
                        </div>
                        <div class="content-tintuc">
                            <h3 class="mb-0">
                                <a class="name-tintuc text-split hover-a text-decoration-none" href="{{ url('slugweb', ['slug' => $v['slugvi']]) }}" title="{{ $v['namevi'] }}">
                                    {{ $v['namevi'] }}
                                </a>
                            </h3>
                            <div class="view-tintuc">
                                <a class="d-inline-block hvr-float-shadow" title="{{ $v['namevi'] }}" href="{{ $v['slugvi'] }}">
                                    <p class="mb-0">
                                        Xem Thêm
                                    </p>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if ($bannermxh->isNotEmpty())
    <div class="wrap-bannermxh">
        <div class="wrap-content ">
            <div class="banner-index">
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:2|margin:10,screen:767|items:3|margin:10,screen:991|items:3|margin:10,screen:1199|items:3|margin:22" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($bannermxh as $v)
                    <div class="box-banner">
                        <a class="scale-img img" href="{{ $v->link  }}" rel=”nofollow” target="_blank" title="{{ $v['namevi'] }}">
                            <img class="w-100 lazy " width="420" height="220" onerror="this.src='{{ thumbs('thumbs/420x220x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('photo', '420x220x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if ($DoiTac->isNotEmpty())
    <div class="wrap-doitac padding-top-bottom">
        <div class="wrap-content ">
            <div class="doitac-index">
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:3|margin:10,screen:767|items:3|margin:10,screen:991|items:4|margin:10,screen:1199|items:6|margin:10" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($DoiTac as $v)
                    <div class="box-doitac">
                        <a class="scale-img img" href="{{ $v->link  }}" rel=”nofollow” target="_blank" title="{{ $v['namevi'] }}">
                            <img class="w-100 lazy " width="201" height="120" onerror="this.src='{{ thumbs('thumbs/201x120x2/assets/images/noimage.png') }}';" data-src="{{ assets_photo('photo', '201x120x2', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif


    {{-- @if ($introduce->isNotEmpty())
    <div class="wrap-introduce padding-top-bottom ">
        <div class="wrap-content">
            <div class="row-introduce">
                <div class="w-tieuchi">
                    @foreach ($SoLieu as $k => $v)
                    <div class="solieu{{ $k }} box-solieu">
    <div class="item_solieu">
        <div class="name-solieu text-split">
            {{ $v['namevi'] }}
        </div>
        <div class="d-flex-solieu">
            <span> {{ $v['sochay'] }}</span> {{ $v['descvi'] }}
        </div>
        <div class="content-solieu text-split">
            {{ $v['contentvi'] }}
        </div>
    </div>
</div>
@if ($k == 4)
@break
@endif
@endforeach
</div>
<div class="introduce-left">
    <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:1|margin:10" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
        @foreach ($slide_gt as $k => $v)
        <div class="pic-introduce">
            <a class="text-decoration-none scale-img img aspect-[300/200]" href="{{ $v['slugvi'] }}" title="{{ $v['namevi'] }}">
                <img width="802" height="380" loading="lazy" class="w-100" onerror="this.src='{{ thumbs('thumbs/802x380x1/assets/images/noimage.png') }}';" src="{{ assets_photo('photo', '802x380x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
            </a>
        </div>
        @endforeach
    </div>

</div>
<div class="introduce-right">
    <div class="title-introduce">
        <h2 class="mb-0">
            {{ $v['namevi'] }}
        </h2>
    </div>
    <div class="desc-introduce">
        {!! Func::decodeHtmlChars($introduce[0]['descvi'] ?? '') !!}
    </div>
</div>

<div class="w-tieuchi-res">
    <div class="d-flex">
        @foreach ($SoLieu as $k => $v)
        <div class="box-solieu">
            <div class="item_solieu">
                <div class="name-solieu text-split">
                    {{ $v['namevi'] }}
                </div>
                <div class="d-flex-solieu">
                    <span> {{ $v['sochay'] }}</span> {{ $v['descvi'] }}
                </div>
                <div class="content-solieu text-split">
                    {{ $v['contentvi'] }}
                </div>
            </div>
        </div>
        @if ($k == 4)
        @break
        @endif
        @endforeach
    </div>
</div>
</div>
</div>
</div>
@endif

<div class="wrap-nangluc" style="background: url({{ assets_photo('photo', '1366x768x1', $banner_file['photo'], 'thumbs') }}) top no-repeat;     background-size: 100% 100%;">
    <div class="wrap-content">
        <div class="w-nangluc">
            <div class="nangluc-index">
                <div class="box-nangluc">
                    <a class="d-inline-block text-decoration-none transition " target="_blank" href="upload/news/{{$nanglucns['file']}}" title="năng lực nhân sự">
                        <p class="mb-0 hvr-float-shadow">
                            năng lực nhân sự
                        </p>
                    </a>
                </div>
                <div class="box-nangluc">
                    <a class="d-inline-block text-decoration-none transition " target="_blank" href="upload/news/{{$nanglucsx['file']}}" title="năng lực sản xuất">
                        <p class="mb-0 hvr-float-shadow">
                            Năng lực sản xuất
                        </p>
                    </a>
                </div>
                <div class="box-nangluc">
                    <a class="d-inline-block text-decoration-none transition " target="_blank" href="upload/news/{{$nangluctb['file']}}" title="năng lực thiết bị">
                        <p class="mb-0 hvr-float-shadow">
                            Năng lực thiết bị
                        </p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@if ($DichVu->isNotEmpty())
<div class="wrap-service padding-top-bottom">
    <div class="wrap-content">
        <div class="title-main">
            <h2 class="mb-0">
                DỊCH VỤ CỦA CHÚNG TÔI
            </h2>
            <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
        </div>
        <div class="box-service">
            <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:2|margin:10,screen:767|items:2|margin:10,screen:991|items:2|margin:10,screen:1199|items:2|margin:20" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                @foreach ($DichVu as $k => $v)
                @component('component.itemService', ['news' => $v])
                @endcomponent
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif


@if ($ProjectList->isNotEmpty())
<div class="wrap-project padding-top-bottom" data-aos="fade-up" data-aos-duration="1000">
    <div class="wrap-content ">
        <div class="title-main">
            <h2 class="mb-0">
                DỰ ÁN THỰC HIỆN
            </h2>
            <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
        </div>

        <div class="list-hot">
            @foreach ($ProjectList as $k => $v)
            <a class="{{ $k == 0 ? 'active' : '' }}" data-url="{{ url('load-news-list-home') }}" data-list="{{ $v->id }}"> {{ $v->namevi ?? '' }} </a>
            @endforeach
        </div>
        <div data-url="{{ url('load-news-list-home') }}" class="paging-news-hot"></div>
    </div>

</div>
@endif

@if ($Album->isNotEmpty())
<div class="wrap-album padding-top-bottom">
    <div class="wrap-content">
        <div class="title-main">
            <h2 class="mb-0">
                HÌNH ẢNH công ty cổ phần bê tông đông phong
            </h2>
            <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
        </div>
        <div class="box-album">
            <div class="row row-album">
                @foreach ($Album as $k => $value)
                <div class="col-md-4 col-sm-6 col-6 col-album">
                    <div class="album-box">
                        <div class="album-image">
                            <a class="scale-img hover-img " data-fancybox="galleryr{{ $value['id'] }}" data-src="{{ assets_photo('product', '', $value['photo']) }}" title="{{ $value['namevi'] }}">
                                <img width="580" height="420" class="w-100 lazy " onerror="this.src='assets/images/noimage.png';" data-src="{{ assets_photo('product', '580x420x1', $value['photo'], 'thumbs') }}" alt="{{ $value['namevi'] }}" title="{{ $value['namevi'] }}" />

                            </a>
                            <div class="name-al">
                                <div class="name-album text-split">
                                    {{ $value['namevi'] }}
                                </div>
                            </div>
                        </div>

                        @if ($value->getPhotos('product')->get()->isNotEmpty())
                        <div class="d-none">
                            @foreach ($value->getPhotos('product')->get() as $kitem => $vitem)
                            <div class="items_item_thuvien">
                                <div class="box_item_thuvien">
                                    <div class="hinh_item_thuvien">
                                        <a class=" text-decoration-none scale-img hover-img" data-fancybox="galleryr{{ $value['id'] }}" data-src="{{ assets_photo('product', '', $vitem->photo, '') }}" data-caption="" title=" {{ $vitem['name' . $lang] ?? '' }}">
                                            <img width="580" height="420" class="lazy  w-100" onerror="this.src='thumbs/580x420x1/assets/images/noimage.png';" data-src="{{ assets_photo('product', '580x420x1', $vitem->photo, 'thumbs') }}" alt="{{ $vitem['name' . $lang] ?? '' }}">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<div class="wrap-vsc padding-top-bottom">
    <div class="wrap-content">
        <div class="vsc-index">
            <div class="tieuchi">
                <div class="title-main">
                    <h2 class="mb-0">
                        VÌ SAO CHỌN CHÚNG TÔI ?
                    </h2>
                    <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
                </div>
                <div class="tieuchi-index">
                    @foreach ($TChi as $k => $v)
                    <div class="box-tieuchi">
                        <div class="pic-tieuchi">
                            <img width="133" height="88" class="lazy" onerror="this.src='{{ thumbs('thumbs/133x88x2/assets/images/noimage.png') }}';" data-src="{{ assets_photo('news', '133x88x2', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                        </div>
                        <div class="info-tieuchi">
                            <div>
                                <h3 class="name-tieuchi text-split">
                                    {{ $v['namevi'] }}
                                </h3>
                                <div class="desc-tieuchi text-split">
                                    {{ $v['descvi'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="chungnhan">
                <div class="title-main">
                    <h2 class="mb-0">
                        chứng nhận
                    </h2>
                    <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
                </div>
                <div class="chungnhan-index">
                    <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:1|margin:10" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                        @foreach ($ChungNhan as $k => $v)
                        <div class="chungnhan-box">
                            <div class="chungnhan-image">
                                <img width="615" height="436" class="lazy" data-fancybox class="w-100" onerror="this.src='{{ thumbs('thumbs/615x436x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('photo', '615x436x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                            </div>
                            <h3 class="name-chungnhan text-split">
                                {{ $v['namevi'] }}
                            </h3>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($TinTuc->isNotEmpty())
<div class="wrap-tintuc padding-top-bottom" data-aos="fade-up" data-aos-duration="1000">
    <div class="wrap-content ">
        <div class="title-main">
            <h2 class="mb-0">
                TIN TỨC - SỰ KIỆN
            </h2>
            <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
        </div>

        <div class="list-hott">
            @foreach ($TinTuc as $k => $v)
            <a class="{{ $k == 0 ? 'active' : '' }}" data-url="{{ url('load-news') }}" data-id="{{ $v->id }}"> {{ $v->namevi ?? '' }} </a>
            @endforeach
        </div>
        <div data-url="{{ url('load-news') }}" class="paging-news-hot2 mb-2"></div>

    </div>

</div>
@endif

@if ($video->isNotEmpty())
<div class="wrap-video  padding-top-bottom">
    <div class="wrap-content ">
        <div class="video_icon">
            <div class="title-main">
                <h2 class="mb-0">
                    TIN TỨC - SỰ KIỆN
                </h2>
                <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
            </div>
            <div class="video-index">
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:1|margin:10,screen:425|items:1|margin:10,screen:575|items:2|margin:10,screen:767|items:2|margin:10,screen:991|items:2|margin:10,screen:1199|items:2|margin:45" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($video as $v)
                    <div class="box-video">
                        <div class="pic-video">
                            <a class="scale-img img block d-video overflow-hidden" data-fancybox="gallery-video" data-src="{{ Func::get_youtube_shorts($v['link_video']) }}" title="{{ $v['namevi'] }}">
                                <img width="578" height="386" class="lazy " onerror="this.src='{{ thumbs('thumbs/578x386x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('news', '578x386x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                            </a>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if ($DoiTac->isNotEmpty())
<div class="wrap-doitac padding-top-bottom">
    <div class="wrap-content ">
        <div class="doitac_icon">
            <div class="title-main">
                <h2 class="mb-0">
                    đối tác của chúng tôi
                </h2>
                <img src="assets/images/li.png" alt="{{ $setting['namevi'] }}" title="{{ $setting['namevi'] }}">
            </div>
            <div class="doitac-index">
                <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:2|margin:10,screen:425|items:2|margin:10,screen:575|items:3|margin:10,screen:767|items:3|margin:10,screen:991|items:4|margin:10,screen:1199|items:6|margin:10" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="300" data-autoplayspeed="500" data-autoplaytimeout="3500" data-dots="0" data-nav="0" data-navcontainer="">
                    @foreach ($DoiTac as $v)
                    <div class="box-doitac">
                        <div class="pic-doitac">
                            <a class="scale-img img" href="{{ $v->link  }}" rel=”nofollow” target="_blank" title="{{ $v['namevi'] }}">
                                <img class="w-100 lazy " width="185" height="106" onerror="this.src='{{ thumbs('thumbs/185x106x2/assets/images/noimage.png') }}';" data-src="{{ assets_photo('photo', '185x106x2', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif --}}
</div>
@endsection
