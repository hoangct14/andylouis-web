<div class=" w-item-video">

    <div class=" w-i-video mb-2">
        <a class="item-video pic-video scale-img text-decoration-none overflow-hidden d-block" data-fancybox="video-{{$news['id']}}" href="{{$news['link_video'] }}" title="{{$news['name' . $lang] }}">

            <img class="img-fit w-100" onerror="this.src='{{ thumbs('thumbs/585x388x1/assets/images/noimage.png') }}';" src="https://img.youtube.com/vi/{{Func::getYoutube($news['link_video']) }}/0.jpg" title="{{ $news['namevi'] }}" alt="{{$news['name' . $lang] }}" />
        </a>
    </div>

    <h3 class=" mb-0"><a class=" text-decoration-none text-uppercase text-center hover-a text-split name-newsnb ">{{ $news['namevi'] }}</a></h3>

</div>