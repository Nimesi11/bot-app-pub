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
                <th scope="col">Название воронки</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($funnels as $funnel)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $funnel['name'] }}</td>
                    <td>
                        <a href="#" data-item-id="{{ $funnel['id'] }}" class="btn btn-danger btn-sm deleteItemBtn">Удалить</a>
                        <a href="#" data-item-id="{{ $funnel['id'] }}" class="btn btn-info btn-sm editItemBtn">Редактировать</a>
                        <a href="/bot/{{ $botId }}/funnel/{{ $funnel['id'] }}/rule" target="_blank" class="btn btn-info btn-sm showItemRuleBtn">Показать правила</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <a href="#" class="btn btn-primary" id="createFunnelBtn">Создание новой воронки</a>
    </main>

    <div class="modal fade" id="createFunnelModal" tabindex="-1" role="dialog" aria-labelledby="createFunnelModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createFunnelModalLabel">Создание новой воронки</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="createBotForm" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="funnelName">Название</label>
                            <input type="text" class="form-control" id="funnelName" name="name" required>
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
                    <h5 class="modal-title" id="editItemModelLabel">Обновление воронки</h5>
                    <button type="button" class="close editItem" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editItemForm">
                        <div class="form-group">
                            <input type="hidden" class="form-control" id="funnelId" name="name" required>
                            <label>Название</label>
                            <input type="text" class="form-control" id="funnelUpdateName" name="funnelUpdateName" required>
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
        document.getElementById('createFunnelBtn').addEventListener('click', function() {
            $('#createFunnelModal').modal('show');
        });

        $(document).ready(function() {
            let funnels = @json($funnels);

            $('#createBtn').on('click', function(e) {
                e.preventDefault();

                const formData = $('#createBotForm').serialize();

                $.ajax({
                    url: '/bot/{{ $botId }}/funnel',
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

                const funnelID = $('#funnelId').attr('value');
                const funnelName = $('#funnelUpdateName').val();
                const token = $('meta[name="csrf-token"]').attr('content');

                // Send form data using AJAX
                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/' + funnelID,
                    type: 'put',
                    data: {
                        name: funnelName,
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

                // Get bot ID from data attribute
                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                // Send AJAX request to /bot/id
                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/' + itemId,
                    type: 'DELETE',
                    data: {
                        '_token': formData
                    },
                    headers: {
                        'X-CSRF-TOKEN': formData
                    },
                    success: function(response) {
                        // Handle success response, e.g. show a success message or reload the page
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response, e.g. show an error message
                        console.error(xhr.responseText);
                    }
                });
            });

            $('.editItemBtn').on('click', function() {
                const inputItemId = document.getElementById('funnelId');
                inputItemId.value = this.dataset.itemId;

                funnels.forEach(function (item) {
                    if (item.id === parseInt(inputItemId.value)) {
                        const inputName = document.getElementById('funnelUpdateName');
                        inputName.value = item.name;
                    }
                })

                $('#editItemModal').modal('show');
            });
        });

        // Create modal
        const closeCreateBtn = document.querySelector("#createFunnelModal .modal-footer .btn-secondary");
        const closeCreateBtnModal = document.querySelector("#createFunnelModal .close");

        closeCreateBtn.addEventListener("click", function() {
            $('#createFunnelModal').modal('hide');
        });
        closeCreateBtnModal.addEventListener("click", function() {
            $('#createFunnelModal').modal('hide');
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
