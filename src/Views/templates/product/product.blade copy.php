@extends('layout')
@section('content')
    <section>
        <div class="wrap-content py-3">
            <div class="title-main">
                <span>{{ $titleMain }}</span>
                <div class="filter"><i class="fa-solid fa-filter"></i>&nbsp; Lọc </div>
            </div>


            {{-- <div class="sort-select" x-data="{ open: false }">
                <p class="click-sort" @click="open = ! open">Sắp xếp: <span class="sort-show">Mới nhất</span></p>
                <div class="sort-select-main sort" x-show="open">
                    <p><a data-sort="1"
                            class="{{ Request()->sort == 1 || empty(Request()->sort) ? 'check' : '' }}"><i></i>Mới
                            nhất</a></p>
                    <p><a data-sort="2" class="{{ Request()->sort == 2 ? 'check' : '' }}"><i></i>Cũ nhất</a></p>
                    <p><a data-sort="3" class="{{ Request()->sort == 3 ? 'check' : '' }}"><i></i>Giá cao đến thấp</a></p>
                    <p><a data-sort="4" class="{{ Request()->sort == 4 ? 'check' : '' }}"><i></i>Giá thấp đến cao</a></p>
                    <input type="hidden" name="url" class="url-search" value="{{ Request()->url() }}" />
                </div>
            </div> --}}
            <div class="flex-product-main">
                @if (!empty($listProperties) && $listProperties->isNotEmpty())
                    <div class="left-product">
                        @foreach ($listProperties as $list)
                            <div class="wr-search p-0">
                                <p class="text-split transition">{{ $list[0]['namevi'] }}</p>
                                <ul class="p-0">
                                    @foreach ($list[1] as $key => $value)
                                        @php
                                            $listP = $list[0]['slugvi'];
                                            $arrayC = !empty(Request()->$listP) ? explode(',', Request()->$listP) : [];
                                        @endphp
                                        <li class="item-search mb-2">
                                            <input {{ in_array($value['id'], $arrayC) ? 'checked' : '' }}
                                                class="ip-search mx-2" id="{{ $list[0]['slugvi'] }}-{{ $list[0]['id'] }}"
                                                type="checkbox" data-list="{{ $list[0]['slugvi'] }}" name="ip-search"
                                                value="{{ $value['id'] }}">
                                            <label for="{{ $list[0]['id'] }}">{{ $value['namevi'] }}</label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

                    </div>
                @endif
                <div class="right-product {{ !empty($listProperties) ? '' : 'w-100' }}">
                  <div class="row row-30">
                      @if (!empty($product))
                      @foreach ($product as $v)
                      <div class="col-width col-20">
                          @component('component.itemProduct', ['product' => $v])

                          @endcomponent
                      </div>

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

