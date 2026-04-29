@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="afterStep">После блока</label>
            <select class="form-control" id="afterStep" name="afterStep" required>
                @foreach($action['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $action['after']['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Дни</label>
            <input type="number" class="form-control" id="day" value="{{ $action['day'] }}">
            <label class="form-label">Часы</label>
            <input type="number" class="form-control" id="hour" value="{{ $action['hour'] }}">
            <label class="form-label">Минуты</label>
            <input type="number" class="form-control" id="minute" value="{{ $action['minute'] }}">
            <label class="form-label">Секунды</label>
            <input type="number" class="form-control" id="seconds" value="{{ $action['seconds'] }}">
        </div>

        <div class="mb-3">
            <label for="beforeStep">Отправить блок</label>
            <select class="form-control" id="beforeStep" name="beforeStep" required>
                @foreach($action['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $action['before']['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Сохранить</button>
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

                // Send form data using AJAX
                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/delay/' + {{ $action['id'] }},
                    type: 'put',
                    data: {
                        after: afterStep,
                        before: beforeStep,
                        day: day,
                        hour: hour,
                        seconds: seconds,
                        minute: minute,
                        '_token': token
                    },
                    success: function(response) {
                        // location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            });
        });
    </script>
@endsection
