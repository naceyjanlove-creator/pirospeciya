@extends('layouts.app')

@section('title', 'Программы шоу — ПироСПЕЦиЯ')

@section('content')
<div class="container py-5" style="margin-top: 90px;">
    <h1 class="text-center mb-5" style="font-family: 'Cygre ExtraBold', sans-serif; font-size: 3rem;">Наши программы</h1>

    <!-- Программа 1 -->
    <div class="row g-4 align-items-center py-4 border-bottom border-secondary">
        <div class="col-12 col-lg-5">
            <img src="{{ asset('images/heavysmoke.jpg') }}" class="img-fluid rounded" alt="Тяжелый дым">
        </div>
        <div class="col-12 col-lg-7">
            <h2 class="mb-3" style="font-family: 'Cygre ExtraBold', sans-serif;">Тяжелый дым</h2>
            <p style="color: #acacac; font-size: 1.05rem; font-family: 'Cygre Book', sans-serif;">
                Окунуться в сказочную атмосферу поможет тяжелый дым. Жених приглашает невесту на первый танец, запускается нежная музыка, и пару окутывает плотное облако стелющегося дыма, не поднимающегося выше колен и не оставляющего следов.
            </p>
            <ul class="list-unstyled my-3" style="font-size: 1.05rem; font-family: 'Cygre ExtraBold', sans-serif;">
                <li class="mb-1"><strong>Длительность:</strong> до 5 минут (на весь танец)</li>
                <li class="mb-1"><strong>Оборудование:</strong> профессиональный генератор на сухом льду</li>
                <li class="fs-3 fw-bold mt-3">Стоимость: 11 000 р.</li>
            </ul>
            <a href="{{ route('home') }}#application" class="btn btn-primary show-page-btn mt-2">Оформить заявку</a>
        </div>
    </div>

    <!-- Программа 2 -->
    <div class="row g-4 align-items-center py-4 border-bottom border-secondary">
        <div class="col-12 col-lg-5 order-lg-2">
            <img src="{{ asset('images/Pyrotechnicpinwheel.jpg') }}" class="img-fluid rounded" alt="Пиротехническая вертушка">
        </div>
        <div class="col-12 col-lg-7 order-lg-1">
            <h2 class="mb-3" style="font-family: 'Cygre ExtraBold', sans-serif;">Пиротехническая вертушка</h2>
            <p style="color: #acacac; font-size: 1.05rem; font-family: 'Cygre Book', sans-serif;">
                Эффектное вращающееся колесо из холодных сценических фонтанов, создающее огненно-искровой круг высотой до 3 метров. Идеально для кульминации первого танца, поздравления или эффектного завершения вечера.
            </p>
            <ul class="list-unstyled my-3" style="font-size: 1.05rem; font-family: 'Cygre ExtraBold', sans-serif;">
                <li class="mb-1"><strong>Длительность:</strong> 60 секунд непрерывного горения</li>
                <li class="mb-1"><strong>Безопасность:</strong> холодные искры, сертифицированная пиротехника</li>
                <li class="fs-3 fw-bold mt-3">Стоимость: 4 500 р.</li>
            </ul>
            <a href="{{ route('home') }}#application" class="btn btn-primary show-page-btn mt-2">Оформить заявку</a>
        </div>
    </div>

    <!-- Программа 3 -->
    <div class="row g-4 align-items-center py-4">
        <div class="col-12 col-lg-5">
            <img src="{{ asset('images/fireshow.jpg') }}" class="img-fluid rounded" alt="Огненное шоу">
        </div>
        <div class="col-12 col-lg-7">
            <h2 class="mb-3" style="font-family: 'Cygre ExtraBold', sans-serif;">Огненное шоу «Пламя ночи»</h2>
            <p style="color: #acacac; font-size: 1.05rem; font-family: 'Cygre Book', sans-serif;">
                Динамичное выступление 3 артистов оригинального жанра с огненными веерами, стаффами, пои и синхронным пиротехническим финалом под мощное музыкальное сопровождение.
            </p>
            <ul class="list-unstyled my-3" style="font-size: 1.05rem; font-family: 'Cygre ExtraBold', sans-serif;">
                <li class="mb-1"><strong>Длительность:</strong> 15 минут</li>
                <li class="mb-1"><strong>Артисты:</strong> 3 человека + техник безопасности</li>
                <li class="fs-3 fw-bold mt-3">Стоимость: 12 000 р.</li>
            </ul>
            <a href="{{ route('home') }}#application" class="btn btn-primary show-page-btn mt-2">Оформить заявку</a>
        </div>
    </div>
</div>
@endsection
