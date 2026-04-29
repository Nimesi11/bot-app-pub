@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')

        <div class="mb-3">
            <h3>Количество подписчиков за последние 3 дня</h3>
            <div class="mb-3">
                <label class="form-label" for="selectBot">Бот:</label>
                <select class="form-control" id="selectBot" name="bot" required>
                    @foreach($data['bots'] as $bot)
                        <option value="{{ $bot['id'] }}">{{ $bot['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub1">Саб1:</label>
                <input type="text" class="form-control" id="sub1">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub2">Саб2:</label>
                <input type="text" class="form-control" id="sub2">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub3">Саб3:</label>
                <input type="text" class="form-control" id="sub3">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub4">Саб4:</label>
                <input type="text" class="form-control" id="sub4">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub5">Саб5:</label>
                <input type="text" class="form-control" id="sub5">
            </div>
            <div class="mb-3">
                <p id="reportSubscribers"></p>
            </div>
            <div class="mb-3">
                <label for="inputTimeZone">Выбрать часовой пояс</label>
                <select class="form-control" id="inputTimeZone" name="timeZone" required>
                    @foreach($data['timeZone'] as $itemTimeZone)
                        <option value="{{ $itemTimeZone['value'] }}" @selected($itemTimeZone['value'] == 'Europe/Moscow')>{{ $itemTimeZone['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <button type="button" id="buttonPdp" class="btn btn-primary mt-3">Получить</button>
            </div>
        </div>

    </main>

    <script>
        $(document).ready(function() {
            $('#buttonPdp').on('click', function () {
                const bot = $('#selectBot').val();
                const sub1 = $('#sub1').val();
                const sub2 = $('#sub2').val();
                const sub3 = $('#sub3').val();
                const sub4 = $('#sub4').val();
                const sub5 = $('#sub5').val();

                $.ajax({
                    url: '/reports/chats/subscribers/' + bot,
                    type: 'post',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'sub1': sub1,
                        'sub2': sub2,
                        'sub3': sub3,
                        'sub4': sub4,
                        'sub5': sub5,
                        'timeZone': $('#inputTimeZone').val(),
                    },
                    success: function(response) {
                        const blockForReport = $('#reportSubscribers');
                        blockForReport.html(response.text);
                    },
                    error: function(xhr, status, error) {
                        console.log(error)
                    }
                });
            });
        });
    </script>
@endsection
