@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="step">При отправке блока</label>
            <select class="form-control" id="step" name="step" required>
                @foreach($data['botSteps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($data['ruleProjectAction']['step'] == $step['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="action">Выполнить</label>
            <select class="form-control" id="action" name="action" required>
                @foreach($data['actions'] as $action)
                    <option value="{{ $action['id'] }}" @selected($data['ruleProjectAction']['action'] == $action['id'])>{{ $action['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Обновить</button>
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
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/project-action/{{ $data['ruleProjectAction']['id'] }}',
                    type: 'put',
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
