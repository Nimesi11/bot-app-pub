@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="inputStep">Блок</label>
            <select class="form-control" id="inputStepButton" name="button" required>
                @foreach($data['steps'] as $step)
                    <option value="{{ $step['id'] }}">{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputMessage">Сообщение</label>
            <select class="form-control" id="inputMessageButton" required>
            </select>
        </div>
        <div class="mb-3">
            <label for="inputButton">Кнопка</label>
            <select class="form-control" id="inputButton" name="button" required>
            </select>
        </div>
        <div class="mb-3">
            <label for="inputStep">Выполнить</label>
            <select class="form-control" id="inputStep" name="button" required>
                @foreach($data['actions'] as $action)
                    <option value="{{ $action['id'] }}">{{ $action['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Создать</button>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            let messages = @json($data['messages']);
            let buttons = @json($data['buttons']);

            fillMessageAndButtonSelects();

            $('#inputStepButton').change(function () {
                clearMessageSelect();
                clearButtonSelect();
                fillMessageAndButtonSelects();
            })

            $('#inputMessageButton').change(function () {
                clearButtonSelect();
                const message = $('#inputMessageButton').val();
                let selectButtons = $('#inputButton');

                if (buttons[message] !== undefined) {
                    buttons[message].forEach(function (button, index) {
                        selectButtons.append('<option value="'+button.id+'">'+button.title+'</option>')
                    })
                }
            })

            $('#saveBtn').on('click', function(e) {
                e.preventDefault();

                const button = parseInt($('#inputButton').val(), 10);
                const step = parseInt($('#inputStep').val(), 10);
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/project/{{ $projectId }}/project-action-button',
                    type: 'post',
                    data: {
                        button: button,
                        action: step,
                        '_token': token
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            });

            function fillMessageAndButtonSelects() {
                let selectedStep = $('#inputStepButton').val();
                let selectMessages = $('#inputMessageButton');
                let selectButtons = $('#inputButton');

                messages[selectedStep].forEach(function (item, index) {
                    if (index === 0 && buttons[item.id] !== undefined) {
                        buttons[item.id].forEach(function (button, index) {
                            selectButtons.append('<option value="'+button.id+'">'+button.title+'</option>')
                        })
                    }

                    selectMessages.append('<option value="'+item.id+'">'+item.name+'</option>');
                });
            }

            function clearMessageSelect() {
                $('#inputMessageButton').empty();
            }

            function clearButtonSelect() {
                $('#inputButton').empty();
            }
        });
    </script>
@endsection
