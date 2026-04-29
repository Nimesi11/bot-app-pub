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
                <th scope="col">SUB-1</th>
                <th scope="col">SUB-2</th>
                <th scope="col">SUB-3</th>
                <th scope="col">SUB-4</th>
                <th scope="col">SUB-5</th>
                <th scope="col">Искомая ссылка</th>
                <th scope="col">Новая ссылка</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data as $rule)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $rule['sub1'] }}</td>
                    <td>{{ $rule['sub2'] }}</td>
                    <td>{{ $rule['sub3'] }}</td>
                    <td>{{ $rule['sub4'] }}</td>
                    <td>{{ $rule['sub5'] }}</td>
                    <td>{{ $rule['origin_link'] }}</td>
                    <td>{{ $rule['new_link'] }}</td>
                    <td>
                        <a href="#" data-item-id="{{ $rule['id'] }}" class="btn btn-danger btn-sm deleteItemBtn">Удалить</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <button type="submit" id="addBtn" class="btn btn-primary mt-3">Добавить новое правило</button>
        <br>
        <br>

        <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createModalLabel">Добавление нового правила</h5>
                        <button type="button" class="close closeModal" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="createForm" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="sub1">Sub1</label>
                                <input type="text" class="form-control" id="sub1" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="sub2">Sub2</label>
                                <input type="text" class="form-control" id="sub2" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="sub3">Sub3</label>
                                <input type="text" class="form-control" id="sub3" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="sub4">Sub4</label>
                                <input type="text" class="form-control" id="sub4" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="sub5">Sub5</label>
                                <input type="text" class="form-control" id="sub5" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="originLink">Оригинальная ссылка</label>
                                <input type="text" class="form-control" id="originLink" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="newLink">Новая ссылка</label>
                                <input type="text" class="form-control" id="newLink" name="name" required>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary closeModal" data-dismiss="modal">Закрыть</button>
                                <button type="button" class="btn btn-primary" id="createBtn">Сохранить</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function () {
            $('#addBtn').on('click', function () {
                $('#createModal').modal('show');
            });

            $('.closeModal').on('click', function () {
                $('#createModal').modal('hide');
            });

            $('.deleteItemBtn').on('click', function (e) {
                e.preventDefault();
                const ruleId = $(this).data('item-id');

                $.ajax({
                    url: '/bot/{{ $botId  }}/dynamic-link/'+ ruleId +'/delete',
                    type: 'post',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        // e.g. show error message, etc.
                    }
                });
            });

            $('#createBtn').on('click', function () {
                const sub1 = $('#sub1').val();
                const sub2 = $('#sub2').val();
                const sub3 = $('#sub3').val();
                const sub4 = $('#sub4').val();
                const sub5 = $('#sub5').val();
                const originLink = $('#originLink').val();
                const newLink = $('#newLink').val();

                $.ajax({
                    url: '/bot/{{ $botId }}/dynamic-link/create',
                    type: 'post',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'sub1': sub1,
                        'sub2': sub2,
                        'sub3': sub3,
                        'sub4': sub4,
                        'sub5': sub5,
                        'origin_link': originLink,
                        'new_link': newLink,
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        // Handle error response
                        // e.g. show error message, etc.
                    }
                });
            });

        })
    </script>
@endsection
