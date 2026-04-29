@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <table class="table">
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Шаг</th>
                <th scope="col">Тег</th>
                <th scope="col">Действие</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data['stepTags'] as $stepTag)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <th>{{ $stepTag['stepName'] }}</th>
                    <th>{{ $stepTag['tagName'] }}</th>
                    <td>
                        <a href="#" data-item-id="{{ $stepTag['id'] }}" class="btn btn-danger btn-sm deleteItemBtn">Удалить</a>
                        <a href="#" data-item-id="{{ $stepTag['id'] }}" class="btn btn-info btn-sm editItemBtn">Редактировать</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <a href="#" class="btn btn-primary" id="openCreateModal">Добавление тега для шага</a>
    </main>

    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Добавление тега для шага</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="createForm" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="createStep">Шаг</label>
                            <select class="form-control" id="createStep" name="step" required>
                                @foreach($data['steps'] as $step)
                                    <option value="{{ $step['id'] }}">{{ $step['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="createTag">Тег</label>
                            <select class="form-control" id="createTag" name="tag" required>
                                @foreach($data['tags'] as $tag)
                                    <option value="{{ $tag['id'] }}" >{{ $tag['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Закрыть</button>
                            <button type="button" class="btn btn-primary" id="createBtn">Сохранить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editItemModal" tabindex="-1" role="dialog" aria-labelledby="editItemModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editItemModelLabel">Обновление тега для шага</h5>
                    <button type="button" class="close editItem" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editItemForm">
                        <input type="hidden" class="form-control" id="itemId" name="name" required>
                        <div class="form-group">
                            <label for="itemUpdateStep">Шаг</label>
                            <select class="form-control" id="itemUpdateStep" name="step" required>
                                @foreach($data['steps'] as $step)
                                    <option value="{{ $step['id'] }}">{{ $step['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="itemUpdateTag">Тег</label>
                            <select class="form-control" id="itemUpdateTag" name="tag" required>
                                @foreach($data['tags'] as $tag)
                                    <option value="{{ $tag['id'] }}">{{ $tag['name'] }}</option>
                                @endforeach
                            </select>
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

    <script>
        // Open create bot modal when create bot button is clicked
        document.getElementById('openCreateModal').addEventListener('click', function() {
            $('#createModal').modal('show');
        });

        $(document).ready(function() {
            let stepTag = @json($data['stepTags']);

            $('#createBtn').on('click', function(e) {
                e.preventDefault();

                const formData = $('#createForm').serialize();

                $.ajax({
                    url: '/bot/{{ $botId }}/step-tag',
                    type: 'post',
                    data: formData,
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        // e.g. show error message, etc.
                    }
                });
            });

            $('#updateBtn').on('click', function(e) {
                e.preventDefault();

                const itemId = $('#itemId').attr('value');
                const step = $('#itemUpdateStep').val();
                const tag = $('#itemUpdateTag').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                // Send form data using AJAX
                $.ajax({
                    url: '/bot/{{ $botId }}/step-tag/' + itemId,
                    type: 'put',
                    data: {
                        step: step,
                        tag: tag,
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
                    url: '/bot/{{ $botId }}/step-tag/' + itemId,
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
                const inputItemId = document.getElementById('itemId');
                inputItemId.value = this.dataset.itemId;

                // stepTag.forEach(function (item) {
                //     if (item.id === parseInt(inputItemId.value)) {
                //         const inputVariable = document.getElementById('itemUpdateStep');
                //         const inputValue = document.getElementById('itemUpdateValue');
                //
                //         inputVariable.value = item.variable;
                //         inputValue.value = item.value;
                //     }
                // })

                $('#editItemModal').modal('show');
            });
        });

        const closeCreateBtn = document.querySelector("#createModal .modal-footer .btn-secondary");
        const closeCreateBtnModal = document.querySelector("#createModal .close");

        closeCreateBtn.addEventListener("click", function() {
            $('#createModal').modal('hide');
        });
        closeCreateBtnModal.addEventListener("click", function() {
            $('#createModal').modal('hide');
        });

        // Edit modal
        const closeEditBtn = document.querySelector("#editItemModal .modal-footer .btn-secondary");
        const closeEditBtnModal = document.querySelector("#editItemModal .close");

        closeEditBtn.addEventListener("click", function() {
            $('#editItemModal').modal('hide');
        });
        closeEditBtnModal.addEventListener("click", function() {
            $('#editItemModal').modal('hide');
        });
    </script>
@endsection
