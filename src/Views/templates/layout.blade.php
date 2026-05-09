@extends('master')
@section('contentmaster')
<div class="w-color">
        @include('layout.header')
        @include('layout.menu')
        @includeWhen(!empty($slider), 'layout.slider')
        @includeWhen(\NINA\Core\Support\Str::isNotEmpty(BreadCrumbs::get()),'layout.breadcrumbs')

        @yield('content')
        @include('layout.footer')
        @include('layout.extensions')
        @include('layout.strucdata')

</div>
@endsection