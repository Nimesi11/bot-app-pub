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
            <label for="inputProduct">Фин продукт</label>
            <select class="form-control" id="inputProduct" name="button" required>
                @foreach($action['products'] as $product)
                    <option value="{{ $product['id'] }}">{{ $product['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Создать</button>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            let messages = @json($action['messages']);
            let buttons = @json($action['buttons']);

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
                const product = $('#inputProduct').val();
                const step = $('#inputStep').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/payment',
                    type: 'post',
                    data: {
                        button: button,
                        product: product,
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
