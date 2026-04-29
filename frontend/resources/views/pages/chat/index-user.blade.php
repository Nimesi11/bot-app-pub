@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')

        <div style="position: fixed; top: 30%; left: 50%; transform: translate(-50%, -50%); background-color: rgba(0, 0, 0, 0.8); color: #fff; padding: 20px; border-radius: 5px; display: none;" id="loading">Запрос выполняется...</div>

        <div class="m-3">
            <input class="form-control" id="myInput" type="text" placeholder="Поиск..">
            <br>
        </div>
        <div class="container">
            <div class="row">
                <div class="col">
                    <label for="tagFilterHistory">У пользователя есть тег</label>
                    <select class="form-control" id="tagFilterHistory" name="tagFilterHistory" required>
                        <option value="-1"></option>
                        @foreach($data['tags'] as $tag)
                            <option value="{{ $tag['id'] }}">{{ $tag['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col">
                    <label for="tagFilter">Текущий тег</label>
                    <select class="form-control" id="tagFilter" name="tagFilter" required>
                        <option value="-1"></option>
                        @foreach($data['tags'] as $tag)
                            <option value="{{ $tag['id'] }}">{{ $tag['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col">
                    <label for="botFilter">Бот</label>
                    <select class="form-control" id="botFilter" name="botFilter" required>
                        <option value="-1"></option>
                        @foreach($data['bots'] as $bot)
                            <option value="{{ $bot['id'] }}">{{ $bot['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col">
                    <label for="sub1Input">Sub1</label>
                    <input class="form-control" id="sub1Input" type="text" placeholder="Поиск..">
                </div>
                <div class="col">
                    <label for="sub2Input">Sub2</label>
                    <input class="form-control" id="sub2Input" type="text" placeholder="Поиск..">
                </div>
                <div class="col">
                    <label for="sub3Input">Sub3</label>
                    <input class="form-control" id="sub3Input" type="text" placeholder="Поиск..">
                </div>
                <div class="col">
                    <label for="sub4Input">Sub4</label>
                    <input class="form-control" id="sub4Input" type="text" placeholder="Поиск..">
                </div>
                <div class="col">
                    <label for="sub5Input">Sub5</label>
                    <input class="form-control" id="sub5Input" type="text" placeholder="Поиск..">
                </div>
            </div>
            <br>
        </div>
        <div class="m-3">
            @if(!$hidden)
                <label id="searchCount">Найдено: {{ $data['total'] }}</label>
            @endif
            <br>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">ID</th>
                <th scope="col">Бот</th>
                <th scope="col">Телеграм ID</th>
                <th scope="col">Никнейм</th>
{{--                <th scope="col">Баланс</th>--}}
                <th scope="col">Sub1</th>
                <th scope="col">Sub2</th>
                <th scope="col">Sub3</th>
                <th scope="col">Sub4</th>
                <th scope="col">Sub5</th>
                <th scope="col">Реферальный код</th>
{{--                <th scope="col">ClickID</th>--}}
                @if(!$hidden)
                    <th scope="col">Действия</th>
                @endif
            </tr>
            </thead>
            <tbody id="tableUsers">
            @foreach($data['users'] as $user)
                <tr data-number-row="{{ $loop->iteration }}">
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $user['chat_id'] }}</td>
                    <td><a href="/bot/{{ $user['bot']['id'] }}" target="_blank">{{ $user['bot']['name'] }}</a></td>
                    <td>{{ $user['chat_uuid'] }}</td>
                    <td>{{ $user['user']['username'] }}</td>
{{--                    <td>{{ !empty($user['wallets']['use']) ? $user['wallets']['use']['code'] .": ". $user['wallets']['use']['value'] : '-'}}</td>--}}
                    <td>{{ $user['user']['sub1'] }}</td>
                    <td>{{ $user['user']['sub2'] }}</td>
                    <td>{{ $user['user']['sub3'] }}</td>
                    <td>{{ $user['user']['sub4'] }}</td>
                    <td>{{ $user['user']['sub5'] }}</td>
                    <td>{{ $user['referrer']['code'] }}</td>
{{--                    <td style="font-family: monospace">{{ $user['user']['click_id'] }}</td>--}}
                    @if(!$hidden)
                        <td>
                            <a href="#" data-item-id="{{ $user['user']['id'] }}" class="btn btn-danger btn-sm deleteItemBtn">X</a>
                            <a href="#" data-item-id="{{ $user['user']['id'] }}" class="btn btn-info btn-sm sendItemBtn">Send contents</a>
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mb-3">
            <nav aria-label="Page navigation example">
                <ul class="pagination" id="paginationList">
                </ul>
            </nav>
        </div>
        <div class="mb-3">
            <div class="modal fade" id="userWalletModal" tabindex="-1" role="dialog" aria-labelledby="createBotModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="createBotModalLabel">Баланс</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" id="closeUserBalanceModal">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table walletTable" id="tableWallets">
                                <thead>
                                <tr>
                                    <th scope="col">№</th>
                                    <th scope="col">Валюта</th>
                                    <th scope="col">Баланс</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let users = @json($data['users']);
            let bots = @json($data['bots']);
            let currentPage = @json($data['currentPage']);
            let lastPage = @json($data['lastPage']);
            let total = @json($data['total']);
            let previousFilters = @json($data['filters']);
            const hiddenActionButtons = @json($hidden);

            let filters = {
                historyTag: previousFilters.historyTag,
                currentTag: previousFilters.currentTag,
                bot: previousFilters.bot,
                page: currentPage,
            }

            fillFilters()
            buildPaginate()

            $("#myInput").on("keyup", function() {
                const value = $(this).val().toLowerCase();
                $("#tableUsers tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });

            $('.deleteItemBtn').on('click', function() {
                deleteUser(parseInt($(this).data('item-id'), 10));
            });

            $('.openUserWalletModal').on('click', function () {
                openUserWalletModal(parseInt($(this).data('item-id'), 10))
            })

            $('.sendItemBtn').on('change', function () {
                sendAllContentToUser(parseInt($(this).data('item-id'), 10));
            });

            $('#tagFilterHistory').on('change', function () {
                collectFilters();
            });

            $('#tagFilter').on('change', function () {
                collectFilters();
            });

            $('#botFilter').on('change', function () {
                collectFilters();
            });

            $('#sub1Input').on('change', function () {
                collectFilters();
            });

            $('#sub2Input').on('change', function () {
                collectFilters();
            });

            $('#sub3Input').on('change', function () {
                collectFilters();
            });

            $('#sub4Input').on('change', function () {
                collectFilters();
            });

            $('#sub5Input').on('change', function () {
                collectFilters();
            });

            function collectFilters() {
                let bot = parseInt($('#botFilter').val(), 10);
                if (isNaN(bot)) bot = -1;

                let currentTag = parseInt($('#tagFilter').val(), 10);
                if (isNaN(currentTag)) currentTag = -1;

                let historyTag = parseInt($('#tagFilterHistory').val(), 10);
                if (isNaN(historyTag)) historyTag = -1;

                let sub1 = $('#sub1Input').val();
                let sub2 = $('#sub2Input').val();
                let sub3 = $('#sub3Input').val();
                let sub4 = $('#sub4Input').val();
                let sub5 = $('#sub5Input').val();

                filters.historyTag = historyTag !== -1 ? historyTag : null;
                filters.currentTag = currentTag !== -1 ? currentTag : null;
                filters.bot = bot !== -1 ? bot : null;

                sendRequest(bot, currentTag, historyTag, sub1, sub2, sub3, sub4, sub5);
            };

            $('#closeUserBalanceModal').on('click', function () {
                $('#userWalletModal').modal('hide');
                const table = $('#tableWallets');
                const tbody = table.find('tbody');
                table.find('tbody tr').remove();
            })

            function sendRequest(bot, currentTag, historyTag, sub1, sub2, sub3, sub4, sub5) {
                const token = $('meta[name="csrf-token"]').attr('content');

                let data = {
                    bot: bot === -1 ? null : bot,
                    'active-tag': currentTag === -1 ? null : currentTag,
                    'history-tag': historyTag === -1 ? null : historyTag,
                    page: filters.page,
                    'sub1' : sub1,
                    'sub2' : sub2,
                    'sub3' : sub3,
                    'sub4' : sub4,
                    'sub5' : sub5,
                    '_token': token,
                }

                $('#loading').css('display', 'block');

                $.ajax({
                    url: '/chat-user/search',
                    type: 'POST',
                    data: data,
                    success: function(response) {
                        updateTable(response)
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function updateTable(data) {
                users = data.chats;
                total = data.total;
                currentPage = data.currentPage;
                lastPage = data.lastPage;
                filters.page = data.currentPage;

                let label = $('#searchCount');
                label.text('Найдено: ' + total)

                const table = $('#tableUsers');
                table.empty();

                $.each(users, function(index, item) {
                    const row = $('<tr>'); // Создаем новую строку

                    // let balance = item['wallets']['use'].length !== 0
                    //     ? item['wallets']['use']['code'] + ': ' + item['wallets']['use']['value']
                    //     : '-';

                    // let subs = '';
                    //
                    // if (item['user']['sub1'] !== '') subs += item['user']['sub1'] + ' ';
                    // if (item['user']['sub2'] !== '') subs += item['user']['sub2'] + ' ';
                    // if (item['user']['sub3'] !== '') subs += item['user']['sub3'] + ' ';
                    // if (item['user']['sub4'] !== '') subs += item['user']['sub4'] + ' ';
                    // if (item['user']['sub5'] !== '') subs += item['user']['sub5'];

                    row.append('<th scope="row">' + (index + 1) + '</th>');
                    row.append('<td>' + item['chat_id'] + '</td>');
                    row.append('<td><a href="/bot/'+item['bot']['id']+'" target="_blank">' + item['bot']['name'] + '</a></td>');
                    row.append('<td>' + item['chat_uuid'] + '</td>');
                    row.append('<td>' + item['user']['username'] + '</td>');
                    row.append('<td>' + item['user']['sub1'] + '</td>');
                    row.append('<td>' + item['user']['sub2'] + '</td>');
                    row.append('<td>' + item['user']['sub3'] + '</td>');
                    row.append('<td>' + item['user']['sub4'] + '</td>');
                    row.append('<td>' + item['user']['sub5'] + '</td>');
                    row.append('<td>' + item['referrer']['code'] + '</td>');
                    // row.append('<td>' + balance + '</td>');
                    // row.append('<td>' + subs + '</td>');
                    // row.append('<td style="font-family: monospace">' + item['user']['click_id'] + '</td>');

                    if (!hiddenActionButtons) {
                        let actions = '<td>' +
                            '<a href="#" data-item-id="'+ item['user']['id'] +'" class="btn btn-danger btn-sm deleteItemBtn">X</a>' +
                            '<a href="#" data-item-id="'+ item['user']['id'] +'" class="btn btn-info btn-sm sendItemBtn">Отправить всю воронку</a>' +
                            '</td>';

                        row.append(actions);
                    }

                    table.append(row);
                });

                table.find('.deleteItemBtn').click(function() {
                    deleteUser(parseInt($(this).data('item-id'), 10))
                });
                table.find('.openUserWalletModal').click(function() {
                    openUserWalletModal(parseInt($(this).data('item-id'), 10))
                });
                table.find('.sendItemBtn').click(function () {
                    sendAllContentToUser(parseInt($(this).data('item-id'), 10));
                })

                buildPaginate();

                $('#loading').css('display', 'none');
            }

            function buildPaginate() {
                if (currentPage > lastPage) lastPage = currentPage

                const paginationList = $('#paginationList');
                paginationList.empty()

                if (currentPage > 4) {
                    const previousItem = $('<li class="page-item"></li>');

                    let previousLink = '/chat-user?page=' + 1;
                    if (filters.bot !== null) previousLink += '&bot=' + filters.bot;
                    if (filters.currentTag !== null) previousLink += '&current-tag=' + filters.currentTag;
                    if (filters.historyTag !== null) previousLink += '&history-tag=' + filters.historyTag;

                    const previousLinkItem = $('<a class="page-link" href="'+previousLink+'">Первая</a>');
                    previousItem.append(previousLinkItem);
                    paginationList.append(previousItem);
                }

                if (currentPage !== 1) {
                    const previousItem = $('<li class="page-item"></li>');

                    let previousLink = '/chat-user?page=' + (parseInt(currentPage, 10) - 1);
                    if (filters.bot !== null) previousLink += '&bot=' + filters.bot;
                    if (filters.currentTag !== null) previousLink += '&current-tag=' + filters.currentTag;
                    if (filters.historyTag !== null) previousLink += '&history-tag=' + filters.historyTag;

                    const previousLinkItem = $('<a class="page-link" href="'+previousLink+'">Пред.</a>');
                    previousItem.append(previousLinkItem);
                    paginationList.append(previousItem);
                }

                let totalButtons = 3;

                for (let i = currentPage; i <= lastPage; i++) {
                    if (totalButtons === 0) {
                        const item = $('<li class="page-item"></li>');
                        let link = '/chat-user/?page=' + lastPage;
                        if (filters.bot !== null) link += '&bot=' + filters.bot;
                        if (filters.currentTag !== null) link += '&current-tag=' + filters.currentTag;
                        if (filters.historyTag !== null) link += '&history-tag=' + filters.historyTag;
                        const linkItem = $('<a class="page-link" href="'+ link +'">Последняя</a>');

                        item.append(linkItem);
                        paginationList.append(item);
                        break;
                    }

                    let activeClass = i === parseInt(currentPage, 10) ? 'active' : '';
                    const item = $('<li class="page-item '+activeClass+'"></li>');
                    let link = '/chat-user/?page=' + i;
                    if (filters.bot !== null) link += '&bot=' + filters.bot;
                    if (filters.currentTag !== null) link += '&current-tag=' + filters.currentTag;
                    if (filters.historyTag !== null) link += '&history-tag=' + filters.historyTag;
                    const linkItem = $('<a class="page-link" href="'+ link +'">'+i+'</a>');

                    item.append(linkItem);
                    paginationList.append(item);
                    totalButtons--;
                }
            }

            function deleteUser(itemId) {
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/chat-user/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function openUserWalletModal(userID) {
                $.each(users.data, function(index, item) {
                    if (item['user']['id'] === userID) {
                        const table = $('#tableWallets');
                        const tbody = table.find('tbody');
                        table.find('tbody tr').remove();

                        for (let i = 0; i < item.wallets.length; i++) {
                            let row = `<tr>
                              <th scope="row">${i + 1}</th>
                              <td>${item.wallets[i].name}</td>
                              <td>${item.wallets[i].value}</td>
                            </tr>`;
                            tbody.append(row)
                        }

                        $('#userWalletModal').modal('show');
                    }
                });
            }

            function sendAllContentToUser(itemId) {
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/chat-user/' + itemId + '/send-funnel',
                    type: 'POST',
                    data: {
                        '_token': formData
                    },
                    success: function(response) {
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function fillFilters() {
                let bot = $('#botFilter');
                let currentTag = $('#tagFilter');
                let historyTag = $('#tagFilterHistory');

                if (filters.bot !== null) bot.val(filters.bot);
                if (filters.currentTag !== null) currentTag.val(filters.currentTag);
                if (filters.historyTag !== null) historyTag.val(filters.historyTag);
            }
        });
    </script>
@endsection
