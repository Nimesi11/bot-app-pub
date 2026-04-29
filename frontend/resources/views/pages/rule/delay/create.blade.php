@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="afterStep">После блока</label>
            <select class="form-control" id="afterStep" name="afterStep" required>
                @foreach($delay['steps'] as $step)
                    <option value="{{ $step['id'] }}">{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Дни</label>
            <input type="number" class="form-control" id="day">
            <label class="form-label">Часы</label>
            <input type="number" class="form-control" id="hour">
            <label class="form-label">Минуты</label>
            <input type="number" class="form-control" id="minute">
            <label class="form-label">Секунды</label>
            <input type="number" class="form-control" id="seconds">
        </div>

        <div class="mb-3">
            <label for="beforeStep">Отправить блок</label>
            <select class="form-control" id="beforeStep" name="beforeStep" required>
                @foreach($delay['steps'] as $step)
                    <option value="{{ $step['id'] }}">{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Создать</button>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            $('#saveBtn').on('click', function(e) {
                e.preventDefault();

                const afterStep = $('#afterStep').val();
                const beforeStep = $('#beforeStep').val();
                const day = $('#day').val();
                const hour = $('#hour').val();
                const minute = $('#minute').val();
                const seconds = $('#seconds').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/delay',
                    type: 'post',
                    data: {
                        after: afterStep,
                        before: beforeStep,
                        day: day,
                        hour: hour,
                        minute: minute,
                        seconds: seconds,
                        '_token': token
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            });
        });
    </script>
@endsection
