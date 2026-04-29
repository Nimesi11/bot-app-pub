@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')

        <div class="m-3">
            <p><a href="/reports/chats">Отчеты по чатам</a></p>
        </div>
        <div class="m-3">
            <p><a href="/reports/mailings">Отчеты по рассылкам</a></p>
        </div>
        <div class="m-3">
            <p><a href="/reports/win-webhooks">Отчет по Win1 вебхукам</a></p>
        </div>

    </main>
@endsection
