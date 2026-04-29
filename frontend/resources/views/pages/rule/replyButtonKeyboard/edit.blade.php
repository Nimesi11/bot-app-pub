@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="inputStep">Блок</label>
            <select class="form-control" id="inputStepButton" name="button" required>
                @foreach($action['stepsWithButton'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $action['button']['step_id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputMessage">Сообщение</label>
            <select class="form-control" id="inputMessageButton" name="button" required>
            </select>
        </div>
        <div class="mb-3">
            <label for="inputButton">Кнопка</label>
            <select class="form-control" id="inputButton" name="button" required>
            </select>
        </div>
        <div class="mb-3">
            <label for="inputStep">Отправить блок</label>
            <select class="form-control" id="inputStep" name="button" required>
                @foreach($action['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] == $action['step']['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Сохранить</button>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            let messages = @json($action['messages']);
            let buttons = @json($action['buttons']);
            let actionButton = @json($action['button']);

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

                const button = $('#inputButton').val();
                const step = $('#inputStep').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/keyboard-button/' + {{ $action['id'] }},
                    type: 'put',
                    data: {
                        button: button,
                        step: step,
                        '_token': token
                    },
                    success: function(response) {
                        //location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            });

            function fillMessageAndButtonSelects() {
                let selectedStep = $('#inputStepButton').val();
                let selectMessages = $('#inputMessageButton');
                let selectButtons = $('#inputButton');

                messages[selectedStep].forEach(function (message, index) {
                    if (message.id === actionButton.message_id) {
                        selectMessages.append('<option value="'+message.id+'" selected>'+message.name+'</option>');

                        if (buttons[message.id] !== undefined) {
                            buttons[message.id].forEach(function (button, index) {
                                if (actionButton.id === button.id) {
                                    selectButtons.append('<option value="'+button.id+'" selected>'+button.title+'</option>')
                                } else {
                                    selectButtons.append('<option value="'+button.id+'">'+button.title+'</option>')
                                }

                            })
                        }
                    } else {
                        selectMessages.append('<option value="'+message.id+'">'+message.name+'</option>');
                    }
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
