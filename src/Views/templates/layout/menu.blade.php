<div class="w-menu">
    <div class="menu">
        <div class="wrap-content">
            <ul class="flex flex-wrap items-center justify-content-center">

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

                <li class="line-menu"></li>

                <li class="group"><a class="transition {{ ($com ?? '') == 'to-chuc-su-kien' ? 'active' : '' }}" href="{{ url('to-chuc-su-kien') }}" title="Tổ chức sự kiện">Tổ chức sự kiện</a></li>

                <li class="line-menu"></li>

                <li class="group"><a class="transition {{ ($com ?? '') == 'dai-ly' ? 'active' : '' }}" href="{{ url('dai-ly') }}" title="Đại lý">Đại lý</a></li>

                <li class="line-menu"></li>

                <li class="group"><a class="transition {{ ($com ?? '') == 'bi-kip' ? 'active' : '' }}" href="{{ url('bi-kip') }}" title="Bí kíp đọc sách cho bé">Bí kíp đọc sách cho bé</a></li>

                {{-- <a href="gio-hang" class="cart-head"><i class="fa-solid fa-cart-shopping mr-5"></i> <span
                    class="count-cart">{{ Cart::count() }}</span></a> --}}
            </ul>
        </div>

    </div>

    @include('layout.mmenu')
</div>


{{-- <li>
                <a class="transition {{ ($com ?? '') == 'san-pham' ? 'active' : '' }}" href="{{ url('san-pham') }}"
title="{{ __('web.sanpham') }}">{{ __('web.sanpham') }}</a>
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
</li> --}}
