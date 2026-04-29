@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <table class="table caption-top">
                <caption>Пропуск блока</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">По кнопке</th>
                    <th scope="col">Отправить блок</th>
                    <th scope="col">Пропустить блок</th>
                    <th scope="col">Добавить блок в очередь отправки</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['action_delay'] as $action)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $action['button']['step_id'] }}/message/{{ $action['button']['message_id'] }}/button/{{ $action['button']['id'] }}"
                               target="_blank">{{ $action['button']['title'] }}</a></td>

                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $action['send']['id'] }}/message"
                               target="_blank">{{ $action['send']['name'] }}</a></td>

                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $action['skip']['id'] }}/message"
                               target="_blank">{{ $action['skip']['name'] }}</a></td>

                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $action['next']['id'] }}/message"
                               target="_blank">{{ $action['next']['name'] }}</a></td>

                        <td>
                            <a href="#" data-item-id="{{ $action['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnActionDelay">Удалить</a>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action-delay/{{ $action['id'] }}/edit"
                               class="btn btn-info btn-sm updateItemBtnTimer" target="_blank">Обновить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action-delay/create"
               class="btn btn-primary" id="openCreateModal" target="_blank">Добавить новое правило пропуска</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Таймер</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">После блока</th>
                    <th scope="col">Время отправки</th>
                    <th scope="col">Отправить блок</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['timers'] as $timer)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $timer['after']['id'] }}/message"
                               target="_blank">
                                {{ $timer['after']['name'] }}</a></td>
                        <td>{{ $timer['time'] }}</td>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $timer['before']['id'] }}/message"
                               target="_blank">
                                {{ $timer['before']['name'] }}</a></td>
                        <td>
                            <a href="#" data-item-id="{{ $timer['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnTimer">Удалить</a>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/timer/{{ $timer['id'] }}/edit"
                               class="btn btn-info btn-sm updateItemBtnTimer" target="_blank">Обновить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/timer/create" target="_blank"
               class="btn btn-primary" id="openCreateModal">Добавить новый таймер</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Задержки</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">После блока</th>
                    <th scope="col">Задержка</th>
                    <th scope="col">Отправить блок</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['delays'] as $delay)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $delay['after']['id'] }}/message"
                               target="_blank">
                                {{ $delay['after']['name'] }}</a></td>
                        <td>{{ $delay['delay'] }}</td>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $delay['before']['id'] }}/message"
                               target="_blank">
                                {{ $delay['before']['name'] }}</a></td>
                        <td>
                            <a href="#" data-item-id="{{ $delay['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnDelay">Удалить</a>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/delay/{{ $delay['id'] }}/edit"
                               class="btn btn-info btn-sm updateItemBtnTimer" target="_blank">Обновить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/delay/create" target="_blank"
               class="btn btn-primary" id="openCreateModal">Добавить новую задержку</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>События</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">По кнопке</th>
                    <th scope="col">Отправить блок</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['actions'] as $action)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $action['button']['step_id'] }}/message"
                               target="_blank">{{ $action['button']['title'] }}</a></td>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $action['stepSend']['id'] }}/message"
                               target="_blank">{{ $action['stepSend']['name'] }}</a></td>
                        <td>
                            <a href="#" data-item-id="{{ $action['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnAction">Удалить</a>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action/{{ $action['id'] }}/edit"
                               class="btn btn-info btn-sm updateItemBtnTimer" target="_blank">Обновить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action/create"
               class="btn btn-primary" id="openCreateModal" target="_blank">Добавить новое событие</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Правила фильтрации контента по тегам</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Если есть активный тег</th>
                    <th scope="col">Разрешить блок</th>
                    <th scope="col">Запретить блок</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($ruleStepTags['list'] as $ruleStepTag)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td><a href="/tag" target="_blank">{{ $ruleStepTag['tag']['name'] }}</a></td>
                        <td>
                            @if($ruleStepTag['is_access_rule'])
                                <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $ruleStepTag['step']['id'] }}/message"
                                   target="_blank">{{ $ruleStepTag['step']['name'] }}</a>
                            @else
                                -
                           @endif
                        </td>
                        <td>
                            @if(!$ruleStepTag['is_access_rule'])
                                <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $ruleStepTag['step']['id'] }}/message"
                                   target="_blank">{{ $ruleStepTag['step']['name'] }}</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="#" data-item-id="{{ $ruleStepTag['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnStepTag">Удалить</a>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule-step-tag/{{ $ruleStepTag['id'] }}/edit"
                               class="btn btn-info btn-sm updateItemBtnTimer" target="_blank">Обновить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule-step-tag/create" target="_blank"
               class="btn btn-primary">Добавить блок в фильтр тега</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Автоответчик ( если пользователь с тегом написал в чат )</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Тег</th>
                    <th scope="col">Отправить</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['answeringMachine'] as $answeringMachine)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $answeringMachine['tag']['name'] }}</td>
                        <td>{{ $answeringMachine['step']['name'] }}</a></td>
                        <td><a href="#" data-item-id="{{ $answeringMachine['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnAnsweringMachine">Удалить</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="mb-3">
                <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/answering-machine/create"
                   target="_blank" class="btn btn-primary">Добавить</a>
            </div>
            <br>
            <br>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Правила для "дублирующихся" пользователей (если в настройках включен соответствуюзий пункт)
                </caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Тег</th>
                    <th scope="col">Отправить</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                    @if(!empty($rule['onlyUniqueUser']))
                        <tr>
                        <th scope="row">1</th>
                        <td>{{ $rule['onlyUniqueUser']['tag']['name'] }}</td>
                        <td>{{ $rule['onlyUniqueUser']['step']['name'] }}</a></td>
                        <td><a href="#" data-item-id="{{ $rule['onlyUniqueUser']['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnUniqueUser">Удалить</a></td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <div class="mb-3">
                <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/unique-user/create"
                   target="_blank" class="btn btn-primary">Добавить</a>
            </div>
            <br>
            <br>
        </div>

        <div class="mb-3">

        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Ответ при нажатии на кнопку клавиатуры</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">По кнопке</th>
                    <th scope="col">Отправить блок</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['replyOnKeyboardButton'] as $reply)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $reply['button']['step_id'] }}/message"
                               target="_blank">{{ $reply['button']['title'] }}</a></td>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $reply['step']['id'] }}/message"
                               target="_blank">{{ $reply['step']['name'] }}</a></td>
                        <td>
                            <a href="#" data-item-id="{{ $reply['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnReplyKeyboard">Удалить</a>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/keyboard-button/{{ $reply['id'] }}/edit"
                               class="btn btn-info btn-sm updateItemBtnTimer" target="_blank">Обновить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/keyboard-button/create"
               class="btn btn-primary" id="openCreateModal" target="_blank">Добавить новое событие</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Группы ответов по кнопке</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Кнопка</th>
                    <th scope="col">Тип группы</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['actionGroups'] as $actionGroup)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $actionGroup['button']['step_id'] }}/message"
                               target="_blank">{{ $actionGroup['button']['title'] }}</a>
                        </td>
                        <td>
                            {{ $actionGroup['group_type'] }}
                        </td>
                        <td>
                            <a href="#" data-item-id="{{ $actionGroup['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnRuleActionGroup">Удалить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action-group/create" target="_blank"
               class="btn btn-primary">Добавить группу</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Покупка продукта по кнопке</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Кнопка</th>
                    <th scope="col">Продукт</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rule['payment'] as $rulePayment)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>
                            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $rulePayment['button']['step_id'] }}/message"
                               target="_blank">{{ $rulePayment['button']['title'] }}</a>
                        </td>
                        <td>
                            {{ $rulePayment['product']['name'] }}
                        </td>
                        <td>
                            <a href="#" data-item-id="{{ $rulePayment['id'] }}"
                               class="btn btn-danger btn-sm deleteItemBtnRulePayment">Удалить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/payment/create" target="_blank"
               class="btn btn-primary">Добавить покупку</a>
            <br><br><br>
        </div>

        @if ($bot['partnerType'] == 'inner')
            <div class="mb-3">
                <table class="table caption-top">
                    <caption>Проверять при отправке</caption>
                    <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col">Если отправили блок</th>
                        <th scope="col">Проверить</th>
                        <th scope="col">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($rule['projectAction'] as $projectAction)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $projectAction['step']['name'] }}</td>
                            <td>{{ $projectAction['action']['name'] }}</a></td>
                            <td>
                                <a href="#" data-item-id="{{ $projectAction['id'] }}"
                                   class="btn btn-danger btn-sm deleteItemBtnProjectAction">Удалить</a>
                                <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/project-action/{{ $projectAction['id'] }}/edit"
                                   class="btn btn-info btn-sm updateItemBtnTimer" target="_blank">Обновить</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/project-action/create"
                   target="_blank" class="btn btn-primary">Добавить</a>
            </div>

            <div class="mb-3">
                <table class="table caption-top">
                    <caption>По кнопке проверить</caption>
                    <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col">По кнопке</th>
                        <th scope="col">Проверить</th>
                        <th scope="col">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($rule['projectActionButton'] as $actionButton)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $actionButton['button']['name'] }}</td>
                            <td>{{ $actionButton['action']['name'] }}</a></td>
                            <td>
                                <a href="#" data-item-id="{{ $actionButton['id'] }}"
                                   class="btn btn-danger btn-sm deleteItemBtnProjectActionButton">Удалить</a>
                                <a href="/bot/{{ $bot['id'] }}/project/{{ $projectId }}/project-action-button/{{ $actionButton['id'] }}"
                                   class="btn btn-info btn-sm updateItemBtnProjectActionButton"
                                   target="_blank">Обновить</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <a href="/bot/{{ $bot['id'] }}/project/{{ $projectId }}/project-action-button/create" target="_blank"
                   class="btn btn-primary">Добавить</a>
            </div>

            <div class="mb-3">
                <table class="table caption-top">
                    <caption>Уведомления по событию</caption>
                    <thead>
                    <tr>
                        <th scope="col">№</th>
                        <th scope="col">Событие</th>
                        <th scope="col">Отправить</th>
                        <th scope="col">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($rule['notificationProjectAction'] as $notificationAction)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $notificationAction['action']['name'] }}</td>
                            <td>{{ $notificationAction['step']['name'] }}</a></td>
                            <td><a href="#" data-item-id="{{ $notificationAction['id'] }}"
                                   class="btn btn-danger btn-sm deleteItemBtnProjectActionNotification">Удалить</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="mb-3">
                    <a href="/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/project-action-notification/create"
                       target="_blank" class="btn btn-primary">Добавить</a>
                </div>
                <br>
                <br>
            </div>
        @endif
    </main>

    <script>
        $(document).ready(function () {
            $('.deleteItemBtnTimer').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/timer/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.deleteItemBtnDelay').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/delay/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.deleteItemBtnAction').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.deleteItemBtnActionDelay').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action-delay/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.deleteItemBtnStepTag').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule-step-tag/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.deleteItemBtnProjectAction').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/project-action/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            $('.deleteItemBtnProjectActionButton').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/project/{{ $projectId }}/project-action-button/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            $('.deleteItemBtnReferralContent').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/referral-content/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.deleteItemBtnProjectActionNotification').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/project-action-notification/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.deleteItemBtnAnsweringMachine').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/answering-machine/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            $('.deleteItemBtnUniqueUser').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/unique-user/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            $('.deleteItemBtnReplyKeyboard').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/keyboard-button/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            $('.deleteItemBtnRuleActionGroup').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/action-group/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            $('.deleteItemBtnRulePayment').on('click', function (e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/payment/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            $('#createBtn').on('click', function (e) {
                e.preventDefault();

                const formData = $('#createForm').serialize();

                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule',
                    type: 'post',
                    data: formData,
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        // Handle error response
                        // e.g. show error message, etc.
                    }
                });
            });

            $('#updateBtn').on('click', function (e) {
                e.preventDefault();

                const itemId = $('#itemId').attr('value');
                const createName = $('#itemUpdateName').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                // Send form data using AJAX
                $.ajax({
                    url: '/bot/{{ $bot['id'] }}/funnel/{{ $funnelId }}/rule/' + itemId,
                    type: 'put',
                    data: {
                        description: createName,
                        '_token': token
                    },
                    success: function (response) {
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                    }
                });
            });
        });
    </script>
@endsection
