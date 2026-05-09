@if (config('app.site_path') == url('home') . '/')
<h1 class="hidden-seoh">{{ $setting->namevi ?? '' }}</h1>
@endif



<div class="slideshow p-0">
    <div class="slide-left">
        <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:1" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="0" data-touchdrag="0" data-smartspeed="800" data-autoplayspeed="800" data-autoplaytimeout="5000" data-dots="0" data-animations="animate__fadeInDown, animate__backInUp, animate__rollIn, animate__backInRight, animate__zoomInUp, animate__backInLeft, animate__rotateInDownLeft, animate__backInDown, animate__zoomInDown, animate__fadeInUp, animate__zoomIn" data-nav="0" data-navcontainer=".control-slideshow">
            @foreach ($slider as $v)
            <div class="slideshow-item block" owl-item-animation>
                <a class="slideshow-image " href="{{ $v->link  }}" rel=”nofollow” target="_blank" title="{{ $v['namevi'] }}">
                    <picture>
                        <source media="(max-width: 500px)" srcset="{{ assets_photo('photo','500x273x1',$v['photo'],'thumbs') }}">
                        <img width="1190" height="650" class="w-100 " onerror="this.src='assets/images/noimage.png';" src="{{ assets_photo('photo','1190x650x1',$v['photo'],'thumbs') }}" alt="{{ $v['namevi'] }}" title="{{ $v['namevi'] }}" />
                    </picture>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    <div class="slide-right">
        <div class="slick in-page" data-dots="0" data-infinite="1" data-arrows="0" data-autoplay='0' data-slidesDefault="2:1" data-lg-items='2:1' data-md-items='2:1' data-sm-items='2:1' data-xs-items="2:1" data-vertical="1">
            @foreach ($slide_link as $v)
            <div class="slide-link-pic block">
                <div class="slide-link">
                    <a class="scale-img" href="{{ $v->link  }}" rel=”nofollow” target="_blank" title="{{ $v['namevi'] }}">
                        <img width="700" height="320" class="w-100 " onerror="this.src='assets/images/noimage.png';" src="{{ assets_photo('photo','700x320x1',$v['photo'],'thumbs') }}" alt="{{ $v['namevi'] }}" title="{{ $v['namevi'] }}" />
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
