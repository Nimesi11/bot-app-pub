@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label class="form-label" for="inputName">Название</label>
            <input type="text" class="form-control" id="inputName" value="{{ $bot['name'] }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="inputLink">Ссылка в телеграме</label>
            <input type="text" class="form-control" id="inputLink" value="{{ $bot['link'] }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="inputToken">Токен</label>
            <input type="text" class="form-control" id="inputToken" value="{{ $bot['token'] }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="inputToken">Бот зарегистрирован в телеграм</label>
            <input type="text" class="form-control" id="inputToken" disabled value="{{ $bot['registerWebhook'] ? 'Да' : 'Нет' }}">
            <br>
            <div class="mb-3">
                <button class="btn btn-outline-dark" id="registerWebhook">Зарегистрировать снова</button>
            </div>
        </div>
        <div class="mb-3">
            <label for="inputTimeZone">Часовой пояс</label>
            <select class="form-control" id="inputTimeZone" name="timeZone" required>
                @foreach($timeZones as $itemTimeZone)
                    <option value="{{ $itemTimeZone['value'] }}" @selected($itemTimeZone['value'] == $bot['timeZone'])>{{ $itemTimeZone['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputProject">Проект</label>
            <select class="form-control" id="inputProject" name="project" required>
                @foreach($projects as $itemProject)
                    <option value="{{ $itemProject['id'] }}" @selected($itemProject['id'] === $bot['project'])>{{ $itemProject['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputCurrency">Отображаемая валюта</label>
            <select class="form-control" id="inputCurrency" name="project" required>
                <option value="-1"></option>
                @foreach($currencies as $currency)
                    <option value="{{ $currency['id'] }}" @selected($currency['id'] === $bot['currency'])>{{ $currency['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputCountry">Гео бота</label>
            <select class="form-control" id="inputCountry" name="start" required>
                @foreach($countries as $country)
                    <option value="{{ $country['id'] }}" @selected($country['id'] === $bot['country'])>{{ $country['full_name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="inputRetentionAccount">Аккаунт обработки</label>
            <select class="form-control" id="inputRetentionAccount" name="start" required>
                @foreach($retentionAccounts as $account)
                    <option value="{{ $account['id'] }}" @selected($account['id'] === $bot['retention_account'])>{{ $account['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            @if($bot['enable'])
                <input type="checkbox" class="form-check-input" id="inputActive" checked>
            @else
                <input type="checkbox" class="form-check-input" id="inputActive">
            @endif
            <label class="form-check-label" for="inputActive">Включен</label>
        </div>
        <div class="mb-3">
            <label for="inputStart">Первое сообщение при запуске</label>
            <select class="form-control" id="inputStart" name="start" required>
                @foreach($steps as $step)
                    <option value="{{ $step['id'] }}" @selected($step['id'] === $start['id'])>{{ $step['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="m-3">
            <p><a href="/bot/{{ $bot['id'] }}/content-link">Редактировать ссылки в контенте</a></p>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="autoSubscribe" @checked($autoSubscribe['enable'])>
            <label class="form-check-label" for="autoSubscribe">Включить автоподписку на все каналы и группы</label>
            <div class="mb-3 modalAutoSubscribe" style="display: none">
                <br>
                <p>При запросе подписки от пользователя, ему можно присвоить тег и/или отправить контент</p>
                <div class="mb-3">
                    <input type="checkbox" class="form-check-input" id="setSubscribeTag" @checked($autoSubscribe['tag'])>
                    <label class="form-check-label" for="setSubscribeTag">Присвоить тег</label>

                    <div class="mb-3 subscribeTagSelect" style="display: none">
                        <label class="form-check-label" for="subscribeTag">Тег</label>
                        <select class="form-control" id="subscribeTag">
                            @foreach($tags as $tag)
                                <option value="{{ $tag['id'] }}" @selected($tag['id'] === $autoSubscribe['tag'])>{{ $tag['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="checkbox" class="form-check-input" id="setSubscribeStep" @checked($autoSubscribe['step'])>
                    <label class="form-check-label" for="setSubscribeStep">Отправить блок</label>

                    <div class="mb-3 subscribeStepSelect" style="display: none">
                        <label for="subscribeStep">Блок</label>
                        <select class="form-control" id="subscribeStep">
                            @foreach($steps as $step)
                                <option value="{{ $step['id'] }}" @selected($step['id'] === $autoSubscribe['step'])>{{ $step['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="answerMachine" @checked($answerMachine['id'] != null)>
            <label class="form-check-label" for="answerMachine">Включить автоответчик на входящие сообщения</label>
            <div class="mb-3 modalAnswerMachine" style="display: none">
                <br>
                <label for="inputAnswerMachine">При получении сообщения от пользователя отправить:</label>
                <select class="form-control" id="inputAnswerMachine">
                    @foreach($steps as $step)
                        <option value="{{ $step['id'] }}" @selected($step['id'] === $answerMachine['step'])>{{ $step['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="moderatorMode" @checked($moderator['id'] != null)>
            <label class="form-check-label" for="moderatorMode">Включить режим модератора</label>

            <div class="mb-3 modalModerator" style="display: none">
                <input type="hidden" class="form-control" id="moderatorId" name="name" value="{{ $moderator['id'] }}" required>
                <label for="moderatorList" class="form-label">Модераторы (список id telegram пользователей через запятую)</label>
                <textarea class="form-control" id="moderatorList" rows="3" maxlength="4096">{{ $moderator['list'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="trackerMode" @checked($tracker['id'] != null)>
            <label class="form-check-label" for="trackerMode">Указать трекер для органического трафика</label>

            <div class="mb-3 modalTracker" style="display: none">
                <input type="hidden" class="form-control" id="trackerId" name="name" value="{{ $tracker['id'] }}" required>
                <label for="trackerValue" class="form-label">Значение (этот аргумент будет передаватся в sub1/sub2/sub3 в зависимости от проект)</label>
                <input type="text" class="form-control" id="trackerValue" value="{{ $tracker['value'] ?? '' }}">
            </div>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="dynamicReplacingLink" @checked($bot['dynamic_link'])>
            <label class="form-check-label" for="dynamicReplacingLink">Включить динамическую подмену ссылок</label>
            <div class="mb-3 dynamicLinkModal" style="display: {{ $bot['dynamic_link'] ? 'block' : 'none' }}">
                <p><a href="/bot/{{ $bot['id'] }}/dynamic-link">Установить правила заменны ссылок от сабов</a></p>
            </div>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="onlyUniqueUsers" @checked($bot['onlyUniqueUsers'])>
            <label class="form-check-label" for="onlyUniqueUsers">Запускать воронку только для уникальных пользователей (Задайте в правилах какой ответ отправлять отклоненным пользователям)</label>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="facebookCustomOptimization" @checked($bot['facebookCustomOptimization'])>
            <label class="form-check-label" for="facebookCustomOptimization">Запустить оптимизацию на Facebook</label>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="facebookOptimization" @checked($bot['facebookOptimization'])>
            <label class="form-check-label" for="facebookOptimization">Запустить оптимизацию на Facebook с GTC</label>
            <div class="mb-3 inputGtcOfferBlock" style="display: none">
                <br>
                <label for="inputGtcOffer">Выберите на какой оффер будет отправляться конверсия:</label>
                <select class="form-control" id="inputGtcOffer">
                    @foreach($gtcOffers as $offer)
                        <option value="{{ $offer['id'] }}" @selected($offer['id'] === $gtcOffer['id'])>{{ $offer['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <input type="checkbox" class="form-check-input" id="activeTraffic" @checked($bot['active_traffic'])>
            <label class="form-check-label" for="activeTraffic">Активный залив</label>
        </div>
        <div class="mb-3">
            <button type="submit" id="updateAllMediaContent" class="btn btn-success">Оптимизировать весь медиа контент</button>
        </div>
        <br>
        <button type="submit" id="saveBotBtn" class="btn btn-primary">Обновить</button>
        <br>
        <br>
        <br>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let autoSubscribe = @json($autoSubscribe);
            let answerMachine = @js($answerMachine);
            let moderator = @json($moderator);
            let tracker = @json($tracker);
            let gtcOffer = @json($gtcOffer);

            if (autoSubscribe['enable']) $('.modalAutoSubscribe').show();
            if (autoSubscribe['tag']) $('.subscribeTagSelect').show();
            if (autoSubscribe['step']) $('.subscribeStepSelect').show();
            if (answerMachine['id']) $('.modalAnswerMachine').show();
            if (gtcOffer['id']) $('.inputGtcOfferBlock').show();
            if (moderator['id']) $('.modalModerator').show();
            if (tracker['id']) $('.modalTracker').show();

            $('#autoSubscribe').change(function () {
                if ($(this).is(':checked')) {
                    $('.modalAutoSubscribe').show();
                } else {
                    $('.modalAutoSubscribe').hide();
                }
            })

            $('#answerMachine').change(function () {
                if ($(this).is(':checked')) {
                    $('.modalAnswerMachine').show();
                } else {
                    $('.modalAnswerMachine').hide();
                }
            })

            $('#moderatorMode').change(function () {
                if ($(this).is(':checked')) {
                    $('.modalModerator').show();
                } else {
                    $('.modalModerator').hide();
                }
            })

            $('#setSubscribeTag').change(function () {
                if ($(this).is(':checked')) {
                    $('.subscribeTagSelect').show();
                } else {
                    $('.subscribeTagSelect').hide();
                }
            })

            $('#setSubscribeStep').change(function () {
                if ($(this).is(':checked')) {
                    $('.subscribeStepSelect').show();
                } else {
                    $('.subscribeStepSelect').hide();
                }
            })

            $('#facebookOptimization').change(function () {
                if ($(this).is(':checked')) {
                    $('.inputGtcOfferBlock').show();
                    $('#facebookCustomOptimization').prop('checked', false);
                } else {
                    $('.inputGtcOfferBlock').hide();
                }
            })

            $('#facebookCustomOptimization').change(function () {
                if ($(this).is(':checked')) {
                    $('#facebookOptimization').prop('checked', false);
                    $('.inputGtcOfferBlock').hide();
                }
            })

            $('#registerWebhook').on('click', function () {
                fetch('/bot/{{ $bot['id'] }}/register-webhook', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    })
                })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            console.error('Ошибка при обновлении данных');
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка при обновлении данных:', error);
                    });
            })

            $('#updateAllMediaContent').on('click', function () {
                fetch('/bot/{{ $bot['id'] }}/optimization-content', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    })
                })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            console.error('Ошибка при обновлении данных');
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка при обновлении данных:', error);
                    });
            })

            $('#trackerMode').change(function () {
                if ($(this).is(':checked')) {
                    $('.modalTracker').show();
                } else {
                    $('.modalTracker').hide();
                }
            })

            $('#dynamicReplacingLink').change(function () {
                if ($(this).is(':checked')) {
                    $('.dynamicLinkModal').show();
                } else {
                    $('.dynamicLinkModal').hide();
                }
            })

            const saveBotBtn = document.getElementById('saveBotBtn');
            saveBotBtn.addEventListener('click', function(event) {
                event.preventDefault(); // Предотвращаем обновление страницы
                const inputName = $('#inputName').val();
                const inputToken = $('#inputToken').val();
                const inputActive = $('#inputActive').is(':checked');
                const inputTimeZone = $('#inputTimeZone').val();
                const inputProject = $('#inputProject').val();
                const inputStart = $('#inputStart').val();
                const inputLink = $('#inputLink').val();
                const inputCurrency = $('#inputCurrency').val();
                const inputReferralMode = $('#inputReferralMode').is(':checked');
                const dynamicReplaceLink = $('#dynamicReplacingLink').is(':checked');
                const onlyUniqueUsers = $('#onlyUniqueUsers').is(':checked');
                const facebookOptimization = $('#facebookOptimization').is(':checked');
                const facebookCustomOptimization = $('#facebookCustomOptimization').is(':checked');
                const activeTraffic = $('#activeTraffic').is(':checked');
                const inputCountry = $('#inputCountry').val();
                const inputRetentionAccount = $('#inputRetentionAccount').val();
                let inputAnswerMachine = null;
                let inputModerator = null;

                let subscribeEnable = false;
                let subscribeTag = null;
                let subscribeStep = null;
                let trackerValue = null;
                let trackerId = null;
                let inputGtcOffer = null;

                if ($('#autoSubscribe').is(':checked')) {
                    subscribeEnable = true;
                    if ($('#setSubscribeTag').is(':checked')) subscribeTag = parseInt($('#subscribeTag').val(), 10);
                    if ($('#setSubscribeStep').is(':checked')) subscribeStep = parseInt($('#subscribeStep').val(), 10);
                }

                if ($('#answerMachine').is(':checked')) {
                    inputAnswerMachine = parseInt($('#inputAnswerMachine').val(), 10);
                }

                if ($('#moderatorMode').is(':checked')) {
                    inputModerator = {
                        id: parseInt($('#moderatorId').val(), 10),
                        list: $('#moderatorList').val(),
                    };
                }

                if ($('#trackerMode').is(':checked')) {
                    trackerId = tracker['id'];
                    trackerValue = $('#trackerValue').val();
                }

                if (facebookOptimization) {
                    inputGtcOffer = parseInt($('#inputGtcOffer').val(), 10);
                }

                const data = {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    name: inputName,
                    token: inputToken,
                    time_zone: inputTimeZone,
                    enable: inputActive,
                    start: parseInt(inputStart, 10),
                    link: inputLink,
                    project: parseInt(inputProject, 10),
                    currency: parseInt(inputCurrency, 10),
                    autoMachine: inputAnswerMachine,
                    moderator: inputModerator,
                    dynamicReplaceLink: dynamicReplaceLink,
                    onlyUniqueUsers: onlyUniqueUsers,
                    facebookOptimization: {
                        enable: facebookOptimization,
                        offer: inputGtcOffer,
                    },
                    facebookCustomOptimization: facebookCustomOptimization,
                    country: inputCountry,
                    retentionAccount: inputRetentionAccount,
                    activeTraffic: activeTraffic,
                    subscribe: {
                        enable: subscribeEnable,
                        step: subscribeStep,
                        tag: subscribeTag
                    },
                    tracker: {
                        id: trackerId,
                        value: trackerValue
                    }
                };

                fetch('/bot/{{ $bot['id'] }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            console.error('Ошибка при обновлении данных');
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка при обновлении данных:', error);
                    });
            });
        });
    </script>
@endsection
