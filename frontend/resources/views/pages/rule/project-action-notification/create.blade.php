@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')

        <div class="mb-3">
            <label for="action">При выполнении события</label>
            <select class="form-control" id="action" name="action" required>
                @foreach($data['actions'] as $action)
                    <option value="{{ $action['id'] }}">{{ $action['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="step">Отправить</label>
            <select class="form-control" id="step" name="step" required>
                @foreach($data['steps'] as $step)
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

                const step = $('#step').val();
                const action = $('#action').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/project-action-notification',
                    type: 'post',
                    data: {
                        step: step,
                        action: action,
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
