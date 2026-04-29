@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label for="inputName">Название</label>
            <input type="text" class="form-control required" id="inputName" value="{{ $data['model']['name'] }}">
        </div>
        <div class="mb-3">
            <label for="inputBot">Бот</label>
            <select class="form-control" id="inputBot" name="bot" required>
                @foreach($data['bots'] as $bot)
                    <option value="{{ $bot['id'] }}" @selected($bot['id'] == $data['model']['bot'])>{{ $bot['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputStep">Блок</label>
            <select class="form-control" id="inputStep" name="step" required>
                <option></option>
            </select>
        </div>
        <div class="mb-3">
            <input class="form-check-input" type="checkbox" id="once" @checked($data['model']['once'])>
            <label class="form-check-label" for="once">
                Один раз
            </label>
        </div>
        <div class="mb-3" id="onceTime">
            <label for="inputOnceTime">Дата и время:</label>
            <input type="datetime-local" id="inputOnceTime" class="form-control" value="{{ $data['model']['onceMailing']['datetime'] }}">
        </div>
        <div class="mb-3" id="regularTime">
            <div class="mb-3">
                <label for="inputRegularTime">Время:</label>
                <input type="time" id="inputRegularTime" class="form-control" value="{{ $data['model']['regularMailing']['time'] }}">
            </div>
            <div class="mb-3">
                <label for="inputRegularPeriod">Период рассылки в днях (по умолчанию всегда 1 - каждый день):</label>
                <input type="number" id="inputRegularPeriod" class="form-control" value="{{ $data['model']['regularMailing']['period'] }}">
            </div>
        </div>

        <div class="mb-3">
            <input class="form-check-input" type="checkbox" value="" id="filterTag" @checked($data['model']['tag']['id'] !== null)>
            <label class="form-check-label" for="filterTag">
                Рассылать по тегу:
            </label>
            <div class="mb-3" style="display: none;" id="tagList">
                <label for="inputTag">Тег</label>
                <select class="form-control" id="inputTag" name="tag" required>
                    @foreach($data['tags'] as $tag)
                        <option value="{{ $tag['id'] }}" @selected($data['model']['tag']['tag_id'] == $tag['id'])>{{ $tag['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
{{--        <div class="mb-3">--}}
{{--            <input class="form-check-input" type="checkbox" value="" id="filterCurrency" @checked($data['model']['filters']['currency'] !== null)>--}}
{{--            <label class="form-check-label" for="filterCurrency">--}}
{{--                Рассылать по валютам и балансу:--}}
{{--            </label>--}}
{{--            <div class="container" style="display: none;" id="filtersList">--}}
{{--                <label for="inputCurrency">Валюта</label>--}}
{{--                <select class="form-control" id="inputCurrency" name="tag" required>--}}
{{--                    @foreach($data['currencies'] as $currency)--}}
{{--                        <option value="{{ $currency['id'] }}" @selected($data['model']['filters']['currency'] == $currency['id'])>{{ $currency['name'] }}</option>--}}
{{--                    @endforeach--}}
{{--                </select>--}}
{{--                <div class="row">--}}
{{--                    <div class="col">--}}
{{--                        <label for="currencyFrom">От:</label>--}}
{{--                        <input type="number" class="form-control required" id="currencyFrom" value="{{ $data['model']['filters']['currencyFrom'] }}">--}}
{{--                    </div>--}}
{{--                    <div class="col">--}}
{{--                        <label for="currencyTo">До:</label>--}}
{{--                        <input type="number" class="form-control required" id="currencyTo" value="{{ $data['model']['filters']['currencyTo'] }}">--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
        <div class="mb-3">
            <input class="form-check-input" type="checkbox" value="" id="deferredCheckBox" @checked($data['model']['isDeferred'])>
            <label class="form-check-label" for="deferredCheckBox">Рассылка по задержке</label>

            <div class="mb-3" id="startDeferredDaysBlock" style="display: {{ $data['model']['isDeferred'] ? 'block' : 'none' }};">
                <label class="form-check-label" for="daysDeferredStartInput">Через сколько дней после получения тега включить рассылку:</label>
                <input type="number" id="daysDeferredStartInput" class="form-control" value="{{ $data['model']['daysDeferredStart'] }}">
            </div>
        </div>
        <div class="mb-3">
            <button type="submit" id="saveBtn" class="btn btn-primary mt-3">Обновить</button>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            let model = @json($data['model']);
            let steps = @json($data['steps']);
            let hasTagFilter = @json($data['model']['tag']['id'] !== null);
            let hasFilters = @json($data['model']['filters']['hasFilters']);

            const inputStep = $('#inputStep');
            const bot = $('#inputBot');

            inputStep.hide();
            inputStep.empty();
            $.each(steps[bot.val()], function(index, step) {
                if (model.step === step.id) {
                    inputStep.append('<option value="' + step.id + ' " selected>' + step.name + '</option>')
                } else {
                    inputStep.append('<option value="' + step.id + '">' + step.name + '</option>');
                }
            });
            inputStep.show();

            if (parseInt(model.once, 10)) {
                $('#regularTime').hide();
                $('#onceTime').show();
            } else {
                $('#regularTime').show();
                $('#onceTime').hide();
            }

            if (model.tag.id !== null) $('#tagList').show();
            if (hasFilters) $('#filtersList').show();

            bot.change(function() {
                inputStep.hide();
                inputStep.empty();
                const botId = $('#inputBot').val();
                $.each(steps[botId], function(index, step) {
                    inputStep.append('<option value="' + step.id + '">' + step.name + '</option>');
                });
                inputStep.show();
            });

            $('#once').change(function() {
                const inputOnce = $('#regularTime');
                const inputRegular = $('#onceTime');

                if($(this).is(':checked')) {
                    inputOnce.hide();
                    inputRegular.show();
                } else {
                    inputOnce.show();
                    inputRegular.hide();
                }
            });

            $('#deferredCheckBox').change(function () {
                const block = $('#startDeferredDaysBlock');
                $(this).is(':checked') ? block.show() : block.hide();
            })

            $('#filterTag').change(function() {
                if($(this).is(':checked')) {
                    hasTagFilter = true;
                    $('#tagList').show();
                } else {
                    $('#tagList').hide();
                    hasTagFilter = false;
                }
            });

            $('#inputName').on('blur', function() {
                if ($(this).val() === '') {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            $('#filterCurrency').change(function () {
                if($(this).is(':checked')) {
                    $('#filtersList').show();
                    hasFilters = true;
                } else {
                    $('#filtersList').hide();
                    hasFilters = false;
                }
            })

            $('#saveBtn').on('click', function(e) {
                e.preventDefault();

                const name = $('#inputName');
                const bot = $('#inputBot').val();
                const step = $('#inputStep').val();
                const once = $("#once").is(":checked") === true ? 1 : 0;
                const time = $('#inputOnceTime');
                const datetime = $('#inputRegularTime');
                const tag = $('#inputTag').val();
                const period = parseInt($('#inputRegularPeriod').val(), 10);
                const isDeferred = $("#deferredCheckBox").is(":checked") === true ? 1 : 0;
                const daysDeferredStartInput = $('#daysDeferredStartInput').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                let filters = {};
                if (hasFilters) {
                    filters.currency = parseInt($('#inputCurrency').val(), 10);
                    filters.currencyFrom = $('#currencyFrom').val();
                    filters.currencyTo = $('#currencyTo').val();
                } else {
                    filters.currency = null;
                }

                let validate = true;

                if (name.val() === '') {
                    name.addClass('is-invalid');
                    validate = false;
                }

                if (time.val() === '' && datetime.val() === '') {
                    if (once) {
                        datetime.addClass('is-invalid');
                    } else {
                        time.addClass('is-invalid');
                    }
                    validate = false
                }

                if (validate) {
                    $.ajax({
                        url: '/mailing/' + {{ $data['model']['id'] }},
                        type: 'put',
                        data: {
                            name: name.val(),
                            bot: bot,
                            step: step,
                            once: once,
                            time: once ? null : datetime.val(),
                            datetime: once ? time.val() : null,
                            tag: hasTagFilter ? tag : null,
                            period: period,
                            isDeferred: isDeferred,
                            daysDeferredStartInput: isDeferred ? daysDeferredStartInput : 0,
                            filters: filters,
                            '_token': token
                        },
                        success: function(response) {
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                        }
                    });
                }
            });
        });
    </script>
@endsection
