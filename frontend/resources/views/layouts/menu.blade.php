@section('menu')
    <div class="d-flex flex-column flex-shrink-0 p-3 text-bg-dark" style="width: 280px; position: fixed; height: 100%">
        <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <svg class="bi pe-none me-2" width="40" height="32"><use xlink:href="#bootstrap"/></svg>
            <span class="fs-4">Конструктор</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            @if(!$hidden)
                <li class="nav-item">
                    <a href="/bot" class="nav-link text-white active" aria-current="page">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#home"/></svg>
                        Боты
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/tag" class="nav-link text-white active" aria-current="page">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#home"/></svg>
                        Теги
                    </a>
                </li>
                <li>
                    <a href="/mailing" class="nav-link text-white">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                        Рассылки
                    </a>
                </li>
                <li>
                    <a href="/mailing-regular" class="nav-link text-white">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                        Регулярные рассылки
                    </a>
                </li>
                <li>
                    <a href="/reports" class="nav-link text-white">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                        Отчеты
                    </a>
                </li>
                <li>
                    <a href="/integration" class="nav-link text-white">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                        Интеграции
                    </a>
                </li>
                <li>
                    <a href="/referral-system" class="nav-link text-white">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                        Реферальные системы
                    </a>
                </li>
            @endif
            <li>
                <a href="/chat-user" class="nav-link text-white">
                    <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                    Пользователи
                </a>
            </li>
            <li>
                <a href="/payment" class="nav-link text-white">
                    <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                    Выплаты
                </a>
            </li>
                <li>
                    <a href="/api/v1/shop" class="nav-link text-white">
                        <svg class="bi pe-none me-2" width="16" height="16"><use xlink:href="#table"/></svg>
                        Магазин
                    </a>
                </li>

        </ul>
        <hr>
        <div class="dropdown">
            <form id="logoutForm" method="post" action="/logout">
                {{ csrf_field() }}
                <button type="submit" class="btn btn-secondary">Выйти</button>
            </form>
        </div>
    </div>

    <script>
        const currentUrl = window.location.href;
        const path = currentUrl.split('/')[3];
        $('a.nav-link').removeClass('active');
        $('a.nav-link[href="/' + path + '"]').addClass('active');
    </script>
@endsection
