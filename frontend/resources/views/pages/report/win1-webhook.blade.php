@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')

        <div class="mb-3">
            <h3>Выгрузка вебхуков 1Win (Все данные представлены по Гринвичу)</h3>
            <div class="mb-3">
                <label class="form-label" for="sub1">Саб1:</label>
                <input type="text" class="form-control" id="sub1">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub2">Саб2:</label>
                <input type="text" class="form-control" id="sub2">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub3">Саб3:</label>
                <input type="text" class="form-control" id="sub3">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub4">Саб4:</label>
                <input type="text" class="form-control" id="sub4">
            </div>
            <div class="mb-3">
                <label class="form-label" for="sub5">Саб5:</label>
                <input type="text" class="form-control" id="sub5">
            </div>
            <div class="mb-3">
                <p id="reportSubscribers"></p>
            </div>
            <div class="mb-3">
                <label class="form-label" for="startDate">Начальная дата:</label>
                <input type="datetime-local" class="form-control" id="startDate">
            </div>
            <div class="mb-3">
                <label class="form-label" for="endDate">Конечная дата:</label>
                <input type="datetime-local" class="form-control" id="endDate">
            </div>
            <div class="mb-3">
                <button type="button" id="buttonPdp" class="btn btn-primary mt-3">Получить</button>
            </div>
        </div>

    </main>

    <script>
        $(document).ready(function () {
            $('#buttonPdp').on('click', function () {
                const sub1 = $('#sub1').val();
                const sub2 = $('#sub2').val();
                const sub3 = $('#sub3').val();
                const sub4 = $('#sub4').val();
                const sub5 = $('#sub5').val();

                // Получаем значения из инпутов
                let startDateValue = $('#startDate').val();
                let endDateValue = $('#endDate').val();

                // Функция для форматирования даты в нужный формат
                function formatDate(date) {
                    let formattedDate = new Date(date);
                    return formattedDate.toISOString().slice(0, 19) + 'Z';
                }

                // Форматируем даты
                const startDate = formatDate(startDateValue);
                const endDate = formatDate(endDateValue);

                fetch('/reports/win-webhooks/histories', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    body: JSON.stringify({
                        'sub1': sub1,
                        'sub2': sub2,
                        'sub3': sub3,
                        'sub4': sub4,
                        'sub5': sub5,
                        'start': startDate,
                        'end': endDate,
                    }),
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        createDownloadInput(blob, 'win-webhooks.xlsx');
                    })
                    .catch(error => {
                        console.error('There has been a problem with your fetch operation:', error);
                    });

                const createDownloadInput = (blob, filename) => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                };
            });
        });
    </script>
@endsection
