@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="tag">Если пользователь уже есть в других ботах, присвоить тег</label>
            <select class="form-control" id="tag" name="tag" required>
                @foreach($data['tags'] as $tag)
                    <option value="{{ $tag['id'] }}">{{ $tag['name'] }}</option>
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

                const tag = $('#tag').val();
                const step = $('#step').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/unique-user',
                    type: 'post',
                    data: {
                        tag: tag,
                        step: step,
                        rule: {{ $ruleId }},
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
