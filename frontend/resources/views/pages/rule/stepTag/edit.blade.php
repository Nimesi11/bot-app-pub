@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="tag">Если есть тег</label>
            <select class="form-control" id="tag" name="tag" required>
                @foreach($data['tags'] as $tag)
                    <option value="{{ $tag['id'] }}" @selected($data['rule']['tag'] == $tag['id'])>{{ $tag['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="step">Блок контента</label>
            <select class="form-control" id="step" name="step" required>
                @foreach($data['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($data['rule']['step'] == $step['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <input class="form-check-input" type="checkbox" id="accessRule" @checked($data['rule']['is_access_rule'])>
            <label for="accessRule">Разрешить отправку блока</label>
        </div>
        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Обновить</button>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            $('#saveBtn').on('click', function(e) {
                e.preventDefault();

                const tag = $('#tag').val();
                const step = $('#step').val();
                const typeRule = $('#accessRule').is(':checked');
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule-step-tag/{{ $data['rule']['id'] }}',
                    type: 'put',
                    data: {
                        tag: tag,
                        step: step,
                        typeRule: typeRule,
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
