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
                <th scope="col">Название</th>
                <th scope="col">Тип контента</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data['messages'] as $message)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $message['name'] }}</td>
                    <td>{{ $message['type'] }}</td>
                    <td>
                        <a href="#" data-item-id="{{ $message['id'] }}" class="btn btn-danger btn-sm deleteItemBtn">Удалить</a>
                        <a href="/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $stepId }}/message/{{ $message['id'] }}/edit" data-item-id="{{ $message['id'] }}"
                           class="btn btn-info btn-sm createItemBtn">Редактировать контент</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <a href="/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $stepId }}/message/create" class="btn btn-primary">Добавить новое сообщение</a>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('.deleteItemBtn').on('click', function(e) {
                e.preventDefault();

                // Get bot ID from data attribute
                const itemId = $(this).data('item-id');
                const formData = $('meta[name="csrf-token"]').attr('content');

                // Send AJAX request to /bot/id
                $.ajax({
                    url: '/bot/{{ $botId }}/funnel/{{ $funnelId }}/rule/{{ $ruleId }}/step/{{ $stepId }}/message/' + itemId,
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
            });
        });
    </script>
@endsection
