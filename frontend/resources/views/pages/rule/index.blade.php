@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <table class="table caption-top">
                <caption>Правила</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">Описание</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rules as $rule)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $rule['description'] }}</td>
                        <td>
                            <a href="#" data-item-id="{{ $rule['id'] }}" class="btn btn-danger btn-sm deleteItemBtn">Удалить</a>
                            <a href="#" data-item-id="{{ $rule['id'] }}" class="btn btn-info btn-sm editItemBtn">Редактировать</a>
                            <a href="/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $rule['id'] }}/edit" target="_blank" class="btn btn-info btn-sm showItemBtn">Редактировать правила</a>
                            <a href="/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $rule['id'] }}/step" target="_blank" class="btn btn-info btn-sm showItemBtn">Редактировать контент</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <a href="#" class="btn btn-primary" id="openCreateRuleModal">Создание нового набора правил</a>
        </div>

        <div class="mb-3">
            <table class="table caption-top">
                <caption>Уведомления по тегу</caption>
                <thead>
                <tr>
                    <th scope="col">№</th>
                    <th scope="col">По тегу</th>
                    <th scope="col">Запустить</th>
                </tr>
                </thead>
                <tbody>
                @foreach($chains['chains'] as $chain)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $chain['tagName'] }}</td>
                        <td>{{ $chain['stepName'] }}</td>
                        <td>
                            <a href="#" data-item-id="{{ $chain['id'] }}" class="btn btn-danger btn-sm deleteItemChainBtn">Удалить</a>
                            <a href="#" data-item-id="{{ $chain['id'] }}" class="btn btn-info btn-sm editItemChainBtn">Редактировать</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <a href="#" class="btn btn-primary" id="openCreateChainModal">Добавить правило запуска цепочки</a>
        </div>
    </main>

    <div class="modal fade" id="createRuleModal" tabindex="-1" role="dialog" aria-labelledby="createRuleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createRuleModalLabel">Создание нового набора правил</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="createName">Описание</label>
                        <input type="text" class="form-control" id="createName" name="description" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Закрыть</button>
                        <button type="button" class="btn btn-primary" id="createBtn">Сохранить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editRuleModal" tabindex="-1" role="dialog" aria-labelledby="editRuleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editItemModelLabel">Обновление набора правил</h5>
                    <button type="button" class="close editItem" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editItemForm">
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="itemId" name="name" required>
                            <label for="itemUpdateName">Описание</label>
                            <input type="text" class="form-control" id="itemUpdateName" name="itemUpdateName" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Закрыть</button>
                            <button type="button" class="btn btn-primary" id="updateBtn">Сохранить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createChainModal" tabindex="-1" role="dialog" aria-labelledby="createChainModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createRuleModalLabel">Создание правила запуск цепочки</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="inputTagCreate">По тегу</label>
                        <select class="form-control" id="inputTagCreate" name="tag" required>
                            @foreach($chains['tags'] as $tag)
                                <option value="{{ $tag['id'] }}">{{ $tag['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputStepCreate">Отправить</label>
                        <select class="form-control" id="inputStepCreate" name="tag" required>
                            @foreach($chains['steps'] as $step)
                                <option value="{{ $step['id'] }}">{{ $step['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Закрыть</button>
                        <button type="button" class="btn btn-primary" id="createChainBtn">Сохранить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editChainModal" tabindex="-1" role="dialog" aria-labelledby="createRuleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editItemModelLabel">Обновление правила запуска цепочки</h5>
                    <button type="button" class="close editItem" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="itemChainId" name="name" required>
                        <label for="inputTagUpdate">По тегу</label>
                        <select class="form-control" id="inputTagUpdate" name="tag" required>
                            @foreach($chains['tags'] as $tag)
                                <option value="{{ $tag['id'] }}">{{ $tag['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputStepUpdate">Отправить</label>
                        <select class="form-control" id="inputStepUpdate" name="step" required>
                            @foreach($chains['steps'] as $step)
                                <option value="{{ $step['id'] }}">{{ $step['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Закрыть</button>
                        <button type="button" class="btn btn-primary" id="updateChainBtn">Сохранить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Open create bot modal when create bot button is clicked
        document.getElementById('openCreateRuleModal').addEventListener('click', function() {
            $('#createRuleModal').modal('show');
        });

        $(document).ready(function() {
            let rules = @json($rules);

            $('#createBtn').on('click', function(e) {
                e.preventDefault();

                const createName = $('#createName').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule',
                    type: 'post',
                    data: {
                        description: createName,
                        '_token': token,
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            });

            $('#updateBtn').on('click', function(e) {
                e.preventDefault();

                const itemId = $('#itemId').attr('value');
                const createName = $('#itemUpdateName').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                // Send form data using AJAX
                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/' + itemId,
                    type: 'put',
                    data: {
                        description: createName,
                        '_token': token
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            });

            $('.deleteItemBtn').on('click', function(e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response, e.g. show an error message
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.editItemBtn').on('click', function() {
                const item = rules.find(function (item) {
                    return item.id === parseInt(this.dataset.itemId);
                }, this);

                $('#itemUpdateName').val(item.description);
                $('#itemId').val(this.dataset.itemId);
                $('#editRuleModal').modal('show');
            });

            //Chain
            $('#openCreateChainModal').on('click', function (e) {
                $('#createChainModal').modal('show');
            })

            $('#createChainBtn').on('click', function (e) {
                e.preventDefault();

                const token = $('meta[name="csrf-token"]').attr('content');
                const tag = $('#inputTagCreate').val();
                const step = $('#inputStepCreate').val();

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/chain',
                    type: 'post',
                    data: {
                        tag: tag,
                        step: step,
                        '_token': token,
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            })

            $('.deleteItemChainBtn').on('click', function(e) {
                e.preventDefault();

                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/chain/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response, e.g. show an error message
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.editItemChainBtn').on('click', function (e) {
                $('#itemChainId').prop('value', this.dataset.itemId);
                $('#editChainModal').modal('show');
            });

            $('#updateChainBtn').on('click', function (e) {
                e.preventDefault();

                const itemId = $('#itemChainId').attr('value');
                const tag = $('#inputTagUpdate').val();
                const step = $('#inputStepUpdate').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/chain/' + itemId,
                    type: 'put',
                    data: {
                        tag: tag,
                        step: step,
                        '_token': token
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                    }
                });
            })
        });

        // Обработчик для кнопок закрытия модальных окон
        $(document).on("click", ".modal-footer .btn-secondary, .close", function() {
            $(this).closest(".modal").modal("hide");
        });
    </script>
@endsection
