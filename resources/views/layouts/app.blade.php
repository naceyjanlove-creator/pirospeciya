<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ПироСПЕЦиЯ')</title>
    <link rel="stylesheet" href="{{ asset('style/bootstrap.min.css') }}">  
    <link rel="stylesheet" href="{{ asset('style/style.css') }}">   
    <link rel="stylesheet" href="https://cloudflare.com">
    <link rel="stylesheet" href="{{ asset('style/style.css') }}">
</head>
<body>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert" style="z-index: 1050;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('error') || $errors->any())
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert" style="z-index: 1050;">
        {{ session('error') ?? $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<header class="header">
    <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="ПироСПЕЦиЯ" width="70" height="64">
                ПироСПЕЦиЯ
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Переключатель навигации">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#advantages">О нас</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('catalog') }}">Каталог услуг</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#application">Бронирование</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#review">Отзывы</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#contacts">Контакты</a>
                    </li>
                </ul>
            <div class="auth-buttons">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.index') }}" class="btn-auth btn-login text-decoration-none">Админстратор</a>
                    @endif
                    <a href="{{ route('profile') }}" class="btn-auth btn-login text-decoration-none">Кабинет</a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-auth btn-register">Выйти</button>
                    </form>
                @else
                    <button class="btn-auth btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">Вход</button>
                    <button class="btn-auth btn-register" data-bs-toggle="modal" data-bs-target="#registerModal">Регистрация</button>
                @endauth
            </div>
            </div>
        </div>
    </nav>
</header>

<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-4">Вход в аккаунт</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label-modal">Email</label>
                        <input type="email" class="form-control form-control-modal" id="loginEmail" name="email" placeholder="example@mail.ru" required>
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label-modal">Пароль</label>
                        <input type="password" class="form-control form-control-modal" id="loginPassword" name="password" placeholder="Введите пароль" required>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">Войти</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-4">Регистрация</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="regName" class="form-label-modal">Ваше ФИО</label>
                        <input type="text" class="form-control form-control-modal" id="regName" name="full_name" placeholder="Иван Иванов Иванович" pattern="^[А-ЯЁ][а-яё]+(\s+[А-ЯЁ][а-яё]+){1,2}$" required>
                    </div>
                    <div class="mb-3">
                    <label for="regEmail" class="form-label-modal">Email</label>
                    <input type="email" class="form-control form-control-modal" id="regEmail" name="email" placeholder="example@mail.ru" required>
                </div>
                <div class="mb-3">
                    <label for="regPhone" class="form-label-modal">Телефон</label>
                    <input type="tel" class="form-control form-control-modal" id="regPhone" name="phone" placeholder="+7 (999) 123-45-67" pattern="\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}" required>
                </div>
                <div class="mb-3">
                    <label for="regPassword" class="form-label-modal">Пароль (от 8 символов)</label>
                    <div class="input-group">
                        <input type="password" class="form-control form-control-modal" id="regPassword" name="password"
                            minlength="8" placeholder="Пароль" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="regConfirmPassword" class="form-label-modal">Подтверждение пароля</label>
                    <div class="input-group">
                        <input type="password" class="form-control form-control-modal" id="regConfirmPassword" name="password_confirmation"
                            minlength="8" placeholder="Повторите пароль" required>
                    </div>
                </div>
                    <button type="submit" class="btn btn-primary mt-2">Зарегистрироваться</button>
                </form>
            </div>
        </div>
    </div>
</div>

<main>
    @yield('content')
</main>

<footer>
    <div class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <p>© {{ date('Y') }} ПироСПЕЦиЯ. Все права защищены.</p>
                <p><a href="{{ route('privacy') }}" class="text-decoration-underline" style="color: #acacac;">Политика обработки персональных данных</a></p>
            </div>
            <div class="footer-social">
                <div class="social-item">
                    <img src="{{ asset('images/icons8-vk-50.png') }}" alt="ВКонтакте">
                    <a href="https://vk.com" target="_blank">ПироСПЕЦиЯ</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<a href="#" title="Вернуться к началу страницы" class="topNubex">
    <img src="{{ asset('images/upbottom(2).svg') }}" alt="Кнопка вверх">
</a>

<button type="button" class="btn btn-primary2" data-bs-toggle="modal" data-bs-target="#callbackModal">
    <img src="{{ asset('images/phone.png') }}" alt="Звонок">
</button>

<div class="modal fade" id="callbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Обратный звонок</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('callback.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="callName" class="form-label-modal">Ваше ФИО</label>
                        <input type="text" class="form-control form-control-modal" id="callName" name="full_name" placeholder="Иван Иванов Иванович" value="{{ auth()->user()->name ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="callPhone" class="form-label-modal">Номер телефона</label>
                        <input type="tel" class="form-control form-control-modal" id="callPhone" name="phone" placeholder="+7 (XXX) XXX-XX-XX" value="{{ auth()->user()->phone ?? '' }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">Перезвоните мне</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('style/bootstrap.bundle.min.js') }}"></script>
<script src="https://cloudflare.com"></script>
</body>
</html>