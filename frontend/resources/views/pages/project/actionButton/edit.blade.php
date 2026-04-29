@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="inputStepButton">Блок</label>
            <select class="form-control" id="inputStepButton" name="button" required>
                @foreach($data['steps'] as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] === $data['action']['step'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputMessageButton">Сообщение</label>
            <select class="form-control" id="inputMessageButton" name="button" required>
            </select>
        </div>
        <div class="mb-3">
            <label for="inputButton">Кнопка</label>
            <select class="form-control" id="inputButton" name="button" required>
            </select>
        </div>
        <div class="mb-3">
            <label for="inputAction">Выполнить</label>
            <select class="form-control" id="inputAction" name="button" required>
                @foreach($data['actions'] as $action)
                    <option value="{{ $action['id'] }}" @selected($action['id'] == $data['action']['project_action'])>{{ $action['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Сохранить</button>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            let messages = @json($data['messages']);
            let buttons = @json($data['buttons']);
            let actionButton = @json($data['action']);

            fillMessageAndButtonSelects();

            $('#inputStepButton').change(function () {
                clearMessageSelect();
                clearButtonSelect();
                fillMessageAndButtonSelects();
            })

            $('#inputMessageButton').change(function () {
                clearButtonSelect();
                const message = $(this).val();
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
                const action = $('#inputAction').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/project/{{ $projectId }}/project-action-button/' + {{ $data['action']['id'] }},
                    type: 'put',
                    data: {
                        button: button,
                        action: action,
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
                let fillMessages = false

                messages[selectedStep].forEach(function (message, index) {
                    if (message.id === actionButton.message) {
                        fillMessages = true
                        selectMessages.append('<option value="'+message.id+'" selected>'+message.name+'</option>');

                        if (buttons[message.id] !== undefined) {
                            buttons[message.id].forEach(function (button, index) {
                                if (actionButton.button === button.id) {
                                    selectButtons.append('<option value="'+button.id+'" selected>'+button.title+'</option>')
                                } else {
                                    selectButtons.append('<option value="'+button.id+'">'+button.title+'</option>')
                                }
                            })
                        }
                    }
                    else {
                        selectMessages.append('<option value="'+message.id+'">'+message.name+'</option>');
                    }
                });

                if (!fillMessages) {
                    let message = selectMessages.val();
                    if (buttons[message] !== undefined) {
                        buttons[message].forEach(function (button, index) {
                            selectButtons.append('<option value="'+button.id+'">'+button.title+'</option>')
                        })
                    }
                }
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
