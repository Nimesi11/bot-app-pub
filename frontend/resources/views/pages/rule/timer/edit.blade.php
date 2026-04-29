@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="inputButton">После блока</label>
            <select class="form-control" id="inputAfter" name="button" required>
                @foreach($timer['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $timer['after']['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <div class="cs-form">
                <label for="time">Отправить в</label>
                <input type="time" class="form-control" id="time" value="{{ $timer['time'] }}" />
            </div>
        </div>
        <div class="mb-3">
            <label for="inputStep">Отправить блок</label>
            <select class="form-control" id="inputBefore" name="button" required>
                @foreach($timer['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $timer['before']['id'])>{{ $step['name'] }}</option>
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

                const after = $('#inputAfter').val();
                const before = $('#inputBefore').val();
                const time = $('#time').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                // Send form data using AJAX
                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/timer/' + {{ $timer['id'] }},
                    type: 'put',
                    data: {
                        after: after,
                        before: before,
                        time: time,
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
