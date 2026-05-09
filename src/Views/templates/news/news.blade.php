@extends('layout')
@section('content')
    <section>
        @if (!empty($news))


            <div class="wrap-content py-5">
                <div class="title-main"><h1>{{$titleMain}}</h1></div>
                <div class="row row-20">
                      @foreach ($news as $k => $v)
                      @if($com == 'tin-tuc')
                       <div class="col-md-3 col-sm-6 col-6 col-20">
                          @component('component.itemNews', ['news' => $v])
                          @endcomponent
                      </div>
                      @else
                       <div class="col-md-4 col-6 col-20">
                          @component('component.itemService', ['news' => $v])
                          @endcomponent
                      </div>
                    
                      @endif
                      @endforeach
                </div>
                {!! $news->appends(request()->query())->links() !!}
            </div>
        
         @else
         <div class="alert alert-warning w-100" role="alert">
             <strong>Đang cập nhật dữ liệu</strong>
         </div>
         @endif

    </section>
@endsection