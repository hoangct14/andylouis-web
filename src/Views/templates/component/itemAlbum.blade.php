@php
use NINA\Models\GalleryModel;
$rowDetailPhotoAb = GalleryModel::select('photo','id')->where('id_parent',$album['id'])->get();
@endphp
<div class="album-box">
    <div class="album-image">
        <a class="scale-img hover-img aspect-[100/100]" data-fancybox="gallery-{{$album['id']}}" data-src="{{ assets_photo('product', '', $album['photo']) }}" title="{{ $album['namevi'] }}">
            <img width="448" height="448" class="w-100 lazy" onerror="this.src='assets/images/noimage.png';" data-src="{{ assets_photo('product', '448x448x1', $album['photo'], 'thumbs') }}" alt="{{ $album['namevi'] }}" title="{{ $album['namevi'] }}" />

        </a>
    </div>
    <div class=" box-name-album text-center">
        <h3 class=" mb-0"><a class=" text-decoration-none hover-a name-newsnb text-split mb-0">{{ $album['namevi'] }}</a></h3>

    </div>
    <div class="d-none">
        @foreach ($rowDetailPhotoAb ?? [] as $k => $v )
        <a class="album-image scale-img mb-0" data-fancybox="gallery-{{$album['id']}}" data-src="{{ assets_photo('product', '', $v['photo']) }}" data-caption="" title="<?= $v['name' . $lang] ?>">
            <img width="448" height="448" onerror="this.src='{{ thumbs('thumbs/448x448x1/assets/images/noimage.png') }}';" src="{{ assets_photo('product', '448x448x1', $v['photo'], 'thumbs') }}" alt="{{ $v['namevi'] }}">
        </a>
        @endforeach
    </div>

</div>
