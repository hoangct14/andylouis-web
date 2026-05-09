<div class="menu-res">
    <div class="wrap-content">
        <div class="menu-bar-res d-flex align-items-center justify-content-between ">
            <div class="width_mn"><a id="hamburger" href="#menu" title="Menu"><span></span></a></div>
            <div class="logo-heade-mb">
                <a class="d-inline-block mt-0" href="" title="{{ $setting->namevi }}">
                    <img src="{{ assets_photo('photo', '', $logoPhoto->photo, '') }}" alt="{{ $setting->namevi }}">
                </a>
            </div>
            <div class="search-res">
                <p class="icon-search transition"><i class="fal fa-search"></i></p>
                <div class="search-grid w-clear">
                    <input type="text" name="keyword-res" id="keyword-res" placeholder="{{ __('web.nhaptukhoatimkiem') }}" onkeypress="doEnter(event,'keyword-res');" />
                    <p onclick="onSearch('keyword-res');"><i class="fal fa-search"></i></p>
                </div>
            </div>
        </div>
    </div>
</div>
<nav id="menu">
    <ul>
        <li><a class="transition {{ ($com ?? '') == 'trang-chu' ? 'active' : '' }}" href="" title=" {{ __('web.home') }}">
                {{ __('web.home') }}
            </a></li>

        <li><a class="transition {{ ($com ?? '') == 'gioi-thieu' ? 'active' : '' }}" href="{{ url('gioi-thieu') }}" title="Giới thiệu">Giới thiệu</a></li>

        <li class="group"><a class="transition {{ ($com ?? '') == 'hoc-lieu' ? 'active' : '' }}" href="{{ url('hoc-lieu') }}" title="Học liệu">Học liệu</a>
            @if ($listProductMenu->isNotEmpty())
            <ul>
                @foreach ($listProductMenu ?? [] as $vlist)
                <li class="group">
                    <a class="transition {{ ($idList ?? 0) == $vlist->id ? 'active' : '' }}" href="{{ url('slugweb', ['slug' => $vlist->slugvi]) }}" title="{{ $vlist->namevi }}">{{ $vlist->namevi }}</a>
                    @if ($vlist->getCategoryCats->isNotEmpty())
                    <ul>
                        @foreach ($vlist->getCategoryCats as $vcat)
                        <li>
                            <a class="transition" href="{{ url('slugweb', ['slug' => $vcat->slugvi]) }}" title="{{ $vcat->namevi }}">{{ $vcat->namevi }}</a>
                            @if ($vcat->getCategoryItems->isNotEmpty())
                            <ul>
                                @foreach ($vcat->getCategoryItems as $vitem)
                                <li>
                                    <a class="transition" href="{{ url('slugweb', ['slug' => $vitem->slugvi]) }}" title="{{ $vitem->namevi }}">{{ $vitem->namevi }}</a>
                                    @if ($vitem->getCategorySubs->isNotEmpty())
                                    <ul>
                                        @foreach ($vitem->getCategorySubs as $vsub)
                                        <li>
                                            <a class="transition" href="{{ url('slugweb', ['slug' => $vsub->slugvi]) }}" title="{{ $vsub->namevi }}">{{ $vsub->namevi }}</a>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </li>
                @endforeach
            </ul>
            @endif
        </li>

        <li class="group"><a class="transition {{ ($com ?? '') == 'to-chuc-su-kien' ? 'active' : '' }}" href="{{ url('to-chuc-su-kien') }}" title="Tổ chức sự kiện">Tổ chức sự kiện</a></li>


        <li class="group"><a class="transition {{ ($com ?? '') == 'dai-ly' ? 'active' : '' }}" href="{{ url('dai-ly') }}" title="Đại lý">Đại lý</a></li>

        <li class="group"><a class="transition {{ ($com ?? '') == 'bi-kip' ? 'active' : '' }}" href="{{ url('bi-kip') }}" title="Bí kíp đọc sách cho bé">Bí kíp đọc sách cho bé</a></li>


        <li class="group"><a class="transition {{ ($com ?? '') == 'album' ? 'active' : '' }}" href="{{ url('album') }}" title="Album">Album</a></li>

        <li class="group"><a class="transition {{ ($com ?? '') == 'tin-tuc' ? 'active' : '' }}" href="{{ url('tin-tuc') }}" title="Tin tức">Tin tức</a>
        </li>

        <li class="group"><a class="transition {{ ($com ?? '') == 'lien-he' ? 'active' : '' }}" href="{{ url('lien-he') }}" title="Liên hệ">Liên hệ</a></li>

    </ul>
</nav>
