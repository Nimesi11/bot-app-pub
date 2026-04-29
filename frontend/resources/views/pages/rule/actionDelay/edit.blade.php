@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="inputButton">По кнопке</label>
            <select class="form-control" id="inputButton" name="button" required>
                @foreach($actionDelay['buttons'] as $button)
                    <option value="{{ $button['id'] }}" @selected($button['id'] == $actionDelay['button']['id'])>{{ $button['title'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputStep">Отправить блок</label>
            <select class="form-control" id="inputSend" name="button" required>
                @foreach($actionDelay['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $actionDelay['send']['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputStep">Пропустить блок</label>
            <select class="form-control" id="inputSkip" name="button" required>
                @foreach($actionDelay['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $actionDelay['skip']['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputStep">Поставить в очередь блок</label>
            <select class="form-control" id="inputNext" name="button" required>
                @foreach($actionDelay['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $actionDelay['next']['id'])>{{ $step['name'] }}</option>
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

                const button = $('#inputButton').val();
                const send = $('#inputSend').val();
                const skip = $('#inputSkip').val();
                const next = $('#inputNext').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                // Send form data using AJAX
                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action-delay/' + {{ $actionDelay['id'] }},
                    type: 'put',
                    data: {
                        button: button,
                        send: send,
                        skip: skip,
                        next: next,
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
