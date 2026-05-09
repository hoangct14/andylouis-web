<footer class="footer-w  pd-index">
    <div class="footer-article2">
        <div class="wrap-content flex flex-wrap items-start justify-between">
            <div class="footer-news">
                <h3 class="title-footer">giới thiệu</h3>
                <ul class="footer-ul p-0 m-0 list-none">
                    <li class="mb-2 last:mb-0">
                        <h4 class="mb-0">
                            <a class="d-block text-decoration-none" title="Về chúng tôi" href="gioi-thieu">Về chúng tôi</a>
                        </h4>
                    </li>
                    <li class="mb-2 last:mb-0">
                        <h4 class="mb-0">
                            <a class="d-block text-decoration-none" title="Tin tức & sự kiện" href="tin-tuc">Tin tức & sự kiện</a>
                        </h4>
                    </li>
                    <li class="mb-2 last:mb-0">
                        <h4 class="mb-0">
                            <a class="d-block text-decoration-none" title="Hệ thống phân phối" href="dai-ly">Hệ thống phân phối</a>
                        </h4>
                    </li>
                </ul>
            </div>

            <div class="footer-news">
                <h3 class="title-footer">chăm sóc khách hàng</h3>
                @if ($chinhsach->isNotEmpty())
                <ul class="footer-ul p-0 m-0 list-none">
                    @foreach ($chinhsach as $v)
                    <li class="mb-2 last:mb-0">
                        <h4 class="mb-0">
                            <a class="d-block text-decoration-none " href="{{ url('slugweb', ['slug' => $v->slugvi]) }}">{{ $v->namevi }}</a>
                        </h4>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>

            <div class="footer-news">
                <div class="ft-map">
                    @if (!Func::isGoogleSpeed())
                    <div class="d-maps">
                        {!! Func::decodeHtmlChars($optSetting['coords_iframe'] ?? '') !!}
                    </div>
                    @endif
                </div>
            </div>

            <div class="footer-news">
                <div class="logoft">
                    <a class="d-inline-block" href="" title="{{ $setting->namevi }}">
                        <img width="153" height="153" src="{{ assets_photo('photo', '153x153x1', $logoPhoto->photo, 'thumbs') }}" alt="{{ $setting->namevi }}">
                    </a>
                </div>
                <div class="info-ft">
                    <h2 class="title-footer">{{ $footer->namevi }}</h2>
                    <div class="info-footer">{!! Func::decodeHtmlChars($footer->contentvi ?? '') !!}</div>
                    <p class="copyright   mb-0"> © Bản quyền thuộc về {{$setting['namevi']}}. Designed by Nina</p>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="footer-powered">
        <div class="wrap-content d-flex flex-wrap justify-content-between">
           
            <p class="thongketruycap mb-0">
                <span>Đang online: {{ Statistic::getOnline() }}</span>
    | <span>Hôm qua: {{ Statistic::getTodayRecord() }}</span>|
    <span>Tổng truy cập: {{ Statistic::getTotalRecord() }}</span>
    </p>
    </div>
    </div> --}}
</footer>

{{-- <div class="footer-news">

     <h3 class="title-footer">Chính sách hỗ trợ</h3>
     @if ($chinhsach->isNotEmpty())
     <ul class="footer-ul p-0 m-0 list-none">
         @foreach ($chinhsach as $v)
         <li class="mb-2 last:mb-0">
             <h4 class="mb-0">
                 <a class="d-block text-decoration-none " href="{{ url('slugweb', ['slug' => $v->slugvi]) }}">{{ $v->namevi }}</a>
</h4>
</li>
@endforeach
</ul>
@endif
</div>

<h3 class="title-footer">facebook</h3>

<div class="ft-fanpage">
    @if (!Func::isGoogleSpeed())
    <div class="d-fanpage">
        <div class="content-fanpage">
            @component('component.fanpage', ['fanpage' => $optSetting['fanpage']])
            @endcomponent
        </div>
    </div>
    @endif

</div>

<div class="box-fanpage d-flex">
    <div class="ft-fanpage">
        @if (!Func::isGoogleSpeed())
        <div class="d-fanpage">
            <div class="content-fanpage">
                @component('component.fanpage', ['fanpage' => $optSetting['fanpage']])
                @endcomponent
            </div>
        </div>
        @endif
    </div>
    <div class="ft-map">
        @if (!Func::isGoogleSpeed())
        <div class="d-maps">
            {!! Func::decodeHtmlChars($optSetting['coords_iframe'] ?? '') !!}
        </div>
        @endif
    </div>
</div>

--}}
