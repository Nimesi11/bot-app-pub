@extends('layouts.base')
@extends('layouts.menu')
@include('layouts.breadcrumbs')

@section('content')
    <main class="content">
        @yield('breadcrumbs')
        <div class="mb-3">
            <label class="form-label" for="inputName">Введите код реферера или телеграм ID</label>
            <input type="text" class="form-control" id="inputName">
        </div>
        <br>
        <button type="submit" id="saveBotBtn" class="btn btn-primary">Получить информацию</button>
        <br>
        <br>
        <br>
        <div class="mb-3">
            <p id="reportSubscribers"></p>
        </div>
        <div id="myBlock" style="display: none;" class="mb-3">
            <h3>Укажите карту или кошелек</h3>
            <br>
            <div class="mb-3">
                <div class="mb-3">
                    <input type="number" class="form-control" id="creditCard"
                           placeholder="Введите номер карты для выплаты">
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" id="cryptoWallet"
                           placeholder="Введите номер криптокошелька для выплаты">
                </div>
                <div class="mb-3">
                    <input type="number" class="form-control" id="inputReplenishment" placeholder="Введите размер выплаты">
                </div>
                <div class="mb-3">
                    <label for="inputCurrency">Валюта выплаты ( может отличаться от валюты вознаграждения )</label>
                    <select class="form-control" id="inputCurrency" name="project" required>
                        <option value="-1"></option>
                        @foreach($data['currencies'] as $currency)
                            <option value="{{ $currency['id'] }}">{{ $currency['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <h4>Укажите размер выплаты в валюте вознаграждения ( если валюты одинаковые, продублируйте значение выплаты ). Обязательно к заполнению!</h4>
                <div class="mb-3">
                    <div class="mb-3">
                        <input type="number" class="form-control" id="inputWithdrawal" placeholder="Введите размер выплаты в валюте вознаграждения">
                    </div>
                </div>
            </div>

            <br>
            <button type="button" class="btn btn-primary" id="makePayment">Выплатить</button>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let referrerID = null;
            const saveBotBtn = document.getElementById('saveBotBtn');

            saveBotBtn.addEventListener('click', function (event) {
                event.preventDefault(); // Предотвращаем обновление страницы
                const inputName = $('#inputName').val();

                $.ajax({
                    url: '/payment/search',
                    type: 'post',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        search: inputName,
                    },
                    success: function (response) {
                        const blockForReport = $('#reportSubscribers');
                        blockForReport.html(response.info);

                        if (response.exist) {
                            $("#myBlock").fadeIn();
                            referrerID = response.id
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log(error)
                    }
                });
            });

            $('#makePayment').on('click', function () {
                const inputReplenishment = $('#inputReplenishment').val();
                const inputWithdrawal = $('#inputWithdrawal').val();
                const inputCurrency = $('#inputCurrency').val();
                const creditCard = $('#creditCard').val();
                const cryptoWallet = $('#cryptoWallet').val();

                $.ajax({
                    url: '/payment/pay-out',
                    type: 'post',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        replenishmentValue: inputReplenishment, //Начисление выплаты
                        withdrawalValue: inputWithdrawal, //Списание воз-ния
                        replenishmentCurrency: inputCurrency,
                        referrer: referrerID,
                        creditCard: creditCard,
                        cryptoWallet: cryptoWallet,
                    },
                    success: function (response) {
                        const blockForReport = $('#reportSubscribers');
                        blockForReport.html(response.info);

                        if (response.exist) {
                            $("#myBlock").fadeIn();
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log(error)
                    }
                });
            })
        });
    </script>
@endsection
