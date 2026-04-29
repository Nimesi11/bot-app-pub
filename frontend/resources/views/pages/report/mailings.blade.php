@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@viteReactRefresh
@vite('resources/js/app.jsx')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div id="appReact" data-list="{{ $data }}"></div>
    </main>
@endsection
