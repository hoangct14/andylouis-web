@extends('layout')
@section('content')
<section>
    <div class="wrap-content py-5">
        <div class="title-main">
            <h1>{{ $titleMain }}</h1>
            {{-- <div class="filter"><i class="fa-solid fa-filter"></i>&nbsp; Lọc </div> --}}
        </div>
        <div class="flex-product-main">

            <div class="right-product w-100">
                <div class="row row-20">
                    @if (!empty($product))
                    @foreach ($product as $v)
                    @if($com == 'album')
                    <div class="col-md-3 col-sm-6 col-6 col-20">
                        @component('component.itemAlbum', ['album' => $v])
                        @endcomponent
                    </div>
                    @else
                    <div class="col-width col-20">
                        @component('component.itemProduct', ['product' => $v])
                        @endcomponent
                    </div>
                    @endif
                    @endforeach
                    @endif
                    {!! $product->appends(request()->query())->links() !!}

                </div>
            </div>
        </div>
    </div>
</section>
@endsection

{{-- @if (!empty($product))
            <div class="row row-20">
                @foreach ($product as $k => $v)

                @if($com == 'hinh-anh')
                <div class="col-md-3 col-sm-6 col-6 mb-3">

                    @component('component.itemAlbum', ['album' => $v])

                    @endcomponent
                </div>
                @else
                <div class="col-width col-20">
                    @component('component.itemProduct', ['product' => $v])

                    @endcomponent
                </div>
                @endif
                @endforeach

            </div>
            @endif --}}
