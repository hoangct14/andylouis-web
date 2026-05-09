@if (!empty($NewsAjax))
<div class="p-relative">
    <div class="row row-news">
        @foreach ($NewsAjax as $v)
        <div class="col-md-4 col-sm-6 col-6 col-news">
            @component('component.itemProject', ['news' => $v])
            @endcomponent
        </div>
        @endforeach
    </div>
    {!! $NewsAjax->appends(request()->query())->onEachSide(3)->links('pagination.pagin-ajax') !!}
</div>
@endif
