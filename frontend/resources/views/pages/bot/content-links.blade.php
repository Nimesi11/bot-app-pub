@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <div class="mb-3">
                <label class="form-label" for="searchLink">Найти:</label>
                <input type="text" class="form-control" id="searchLink">
            </div>
            <div class="mb-3">
                <label class="form-label" for="replaceValue">Заменить на:</label>
                <input type="text" class="form-control" id="replaceValue">
            </div>
            <div class="mb-3">
                <button type="button" class="btn btn-primary" id="replaceAllBtn">Заменить</button>
            </div>
        </div>
        <table class="table caption-top">
            <caption>Ссылки в текстовых сообщениях</caption>
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Название сообщения</th>
                <th scope="col">Ссылка</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data['messages'] as $message)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td><a href="{{ $message['msgLink'] }}">{{ $message['name'] }}</a></td>
                    <td>{{ $message['link'] }}</td>
                    <td>
                        <a href="#" data-index="{{ $loop->index }}" class="btn btn-danger btn-sm replaceText">Редактировать</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <table class="table caption-top">
            <caption>Ссылки в кнопках</caption>
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Название сообщения</th>
                <th scope="col">Ссылка</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data['buttons'] as $button)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td><a href="{{ $button['msgLink'] }}">{{ $button['name'] }}</a></td>
                    <td>{{ $button['link'] }}</td>
                    <td>
                        <a href="#" data-index="{{ $loop->index }}" class="btn btn-danger btn-sm replaceButton">Редактировать</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <table class="table caption-top">
            <caption>Ссылки в медиа сообщениях</caption>
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Название сообщения</th>
                <th scope="col">Ссылка</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data['files'] as $msgMedia)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td><a href="{{ $msgMedia['msgLink'] }}">{{ $msgMedia['name'] }}</a></td>
                    <td>{{ $msgMedia['link'] }}</td>
                    <td>
                        <a href="#" data-index="{{ $loop->index}}" class="btn btn-danger btn-sm replaceMedia">Редактировать</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <br>
        <br>
        <br>
        <br>
        <br>

        <div class="modal fade editModal" tabindex="-1" role="dialog" aria-labelledby="replaceLink" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" >Замена ссылки</h5>
                        <button type="button" class="close editItem" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="closeEditModal">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="originLink">Ссылка</label>
                            <input type="text" class="form-control" id="originLink" readonly>

                            <label for="replacementLink">Заменить на</label>
                            <input type="text" class="form-control" id="replacementLink">

                            <input type="hidden" class="form-control" id="index" readonly>
                            <input type="hidden" class="form-control" id="type" readonly>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary closeEditModal" data-dismiss="modal">Закрыть</button>
                            <button type="button" class="btn btn-primary" id="replaceBtn">Заменить</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function () {
            let messageText = @json($data['messages']);
            let buttons = @json($data['buttons']);
            let files = @json($data['files']);

            $('.replaceText').on('click', function () {
                const index = $(this).data('index');

                let msgText = messageText[index];
                $('#originLink').val(msgText['link'])
                $('#index').val(index)
                $('#type').val('messages');

                $('.editModal').modal('show');
            });

            $('.replaceButton').on('click', function () {
                const index = $(this).data('index');

                let button = buttons[index];
                $('#originLink').val(button['link'])
                $('#index').val(index)
                $('#type').val('buttons');
                $('.editModal').modal('show');
            });

            $('.replaceMedia').on('click', function () {
                const index = $(this).data('index');

                let file = files[index];
                $('#originLink').val(file['link'])
                $('#index').val(index)
                $('#type').val('files');
                $('.editModal').modal('show');
            });

            $('.closeEditModal').on('click', function () {
                $('.editModal').modal('hide');
                $('#originLink').val('')
                $('#replacementLink').val('')
            })

            $('#replaceBtn').on('click', function () {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
                const type = $('#type').val();
                const index = $('#index').val();
                const link = $('#originLink').val();
                const replacement = $('#replacementLink').val();

                let modelId = null;
                let number = null;

                if (type === 'messages') {
                    let item = messageText[index];
                    modelId = item['modelId'];
                    number = item['number'];
                } else if (type === 'buttons') {
                    let item = buttons[index];
                    modelId = item['modelId'];
                    number = item['number'];
                } else if (type === 'files') {
                    let item = files[index];
                    modelId = item['modelId'];
                    number = item['number'];
                }

                if (modelId !== null && number !== null) {
                    $.ajax({
                        url: '/bot/{{ $botId }}/content-link',
                        type: 'post',
                        data: {
                            type: type,
                            modelId: modelId,
                            number: number,
                            link: link,
                            replacement: replacement,
                            '_token': csrfToken
                        },
                        success: function(response) {
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.log(error)
                        }
                    });
                }
            })

            $('#replaceAllBtn').on('click', function () {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
                const searchValue = $('#searchLink').val();
                const replaceValue = $('#replaceValue').val();

                if (searchValue !== "" && replaceValue !== "") {
                    $.ajax({
                        url: '/bot/{{ $botId }}/content-link-all',
                        type: 'post',
                        data: {
                            search: searchValue,
                            replace: replaceValue,
                            '_token': csrfToken
                        },
                        success: function(response) {
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.log(error)
                        }
                    });
                }
            })
        })
    </script>
@endsection
