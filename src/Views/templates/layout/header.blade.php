<div class="header z-100">
    <div class="head-top">
        <div class="wrap-content">
            <div class="logo-head d-flex items-center justify-between">
                <div class="slogan">
                    {{ $slogan['namevi'] }}
                </div>
                <div class="menu-head">
                    <ul class="slide_ul flex flex-wrap items-center justify-content-between">
                        <li><a class="transition {{ ($com ?? '') == 'trang-chu' ? 'active' : '' }}" href="" title=" {{ __('web.home') }}">
                                {{ __('web.home') }}
                            </a></li>

                        <li><a class="transition {{ ($com ?? '') == 'gioi-thieu' ? 'active' : '' }}" href="{{ url('gioi-thieu') }}" title="Giới thiệu">Giới thiệu</a></li>

                        <li class="group"><a class="transition {{ ($com ?? '') == 'album' ? 'active' : '' }}" href="{{ url('album') }}" title="Album">Album</a></li>

                        <li class="group"><a class="transition {{ ($com ?? '') == 'tin-tuc' ? 'active' : '' }}" href="{{ url('tin-tuc') }}" title="Tin tức">Tin tức</a>
                        </li>

                        <li class="group"><a class="transition {{ ($com ?? '') == 'lien-he' ? 'active' : '' }}" href="{{ url('lien-he') }}" title="Liên hệ">Liên hệ</a></li>
                        <div class="gg-dich">
                            <div class="box_solang">
                                <a class="text-decoration-none" onclick="doGoogleLanguageTranslator('vi|vi'); return false;" title="viet nam"><img src="assets/images/v2.png" /></a>
                                <a class="text-decoration-none" onclick="doGoogleLanguageTranslator('vi|en'); return false;" title="English"><img src="assets/images/v1.png" /></a>
                            </div>
                            <div id="google_language_translator"></div>
                        </div>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="head-bottom">
        <div class="wrap-content">
            <div class="logo-search d-flex items-center justify-between">
                <div class="box-logo d-flex items-center justify-between">
                    <div class="logo">
                        <div>
                            <div class="effect-run">
                                <a class="d-inline-block" href="" title="{{ $setting->namevi }}">
                                    <img width="153" height="153" src="{{ assets_photo('photo', '153x153x1', $logoPhoto->photo, 'thumbs') }}" alt="{{ $setting->namevi }}">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="search">
                        <div class="flex items-center justify-between">
                            <input type="text" id="keyword" class="search-auto flex-1" placeholder="Bạn cần tìm gì" onkeypress="doEnter(event,'keyword');">
                            <p class="mb-0" onclick="onSearch('keyword');"><img width="21" height="21" src="assets/images/Vector.png" alt="Tìm kiếm">Tìm</p>

                        </div>
                        <div class="show-search"></div>
                    </div>
                </div>
                <div class="hotline-info">
                    <div class="pic-hotline">
                        <img class="fa-bounce" width="40" height="40" src="assets/images/hl2.png" alt="{{ $setting->namevi }}">

                    </div>
                    <div class="info-hotline">
                        {!! Func::formatPhone($optSetting['hotline'] ?? '') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--
    <div class="wrap-content">


        <div class="flex items-center justify-between">
            <a class="logo-header w-[15%]" href="">
                <img src="{{ assets_photo('photo', '', $logoPhoto->photo) }}" alt="{{ $setting->namevi }}">
    </a>
    <div class="search">
        <div class="flex items-center justify-between">
            <input type="text" id="keyword" class="search-auto flex-1" placeholder="Bạn cần tìm sản phẩm gì" onkeypress="doEnter(event,'keyword');">
            <p class="mb-0" onclick="onSearch('keyword');"><i class="fal fa-search"></i></p>
        </div>
        <div class="show-search"></div>
    </div>
    <div class="line-head"></div>
    <a href="gio-hang" class="cart-head"><i class="fa-solid fa-cart-shopping mr-5"></i> <span class="text-cart">Giỏ hàng</span> <span class="count-cart">{{Cart::count()}}</span></a>

</div>
</div> --}}
</div>
