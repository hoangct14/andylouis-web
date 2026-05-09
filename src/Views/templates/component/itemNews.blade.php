 <div class="item-tintuc">
     <div class="img-tintuc ">
         <a class="text-decoration-none scale-img aspect-[200/300]" href="{{ url('slugweb', ['slug' => $news['slugvi']]) }}" title="{{ $news['namevi'] }}">
             <img width="300" height="360" class="lazy w-100" onerror="this.src='{{ thumbs('thumbs/300x360x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('news', '300x360x1', $news['photo'], 'thumbs') }}" alt="{{ $news['namevi'] }}">
         </a>
     </div>
     <div class="content-tintuc">
         <h3 class="mb-0">
             <a class="name-tintuc text-split hover-a text-decoration-none" href="{{ url('slugweb', ['slug' => $news['slugvi']]) }}" title="{{ $news['namevi'] }}">
                 {{ $news['namevi'] }}
             </a>
         </h3>
         <div class="view-tintuc">
             <a class="d-inline-block hvr-float-shadow" title="{{ $news['namevi'] }}" href="{{ $news['slugvi'] }}">
                 <p class="mb-0">
                     Xem Thêm
                 </p>
             </a>
         </div>
     </div>
 </div>


 {{-- <p class="news__time">
                    <i class="fa-sharp fa-regular fa-clock me-2"></i><span>{{\Carbon\Carbon::parse($news->created_at)->format('d/m/Y')}}</span>
 </p> --}}
