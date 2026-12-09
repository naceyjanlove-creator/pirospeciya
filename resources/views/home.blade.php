@extends('layouts.app')

@section('title', 'ПироСПЕЦиЯ — Огненное и пиротехническое шоу')

@section('content')

<!-- Преимущества -->
<section id="advantages">
    <div class="advantages">
        <div class="advantages_title">
            <h1>Больше, чем красивое шоу</h1>
        </div>
        <div class="advantages-content">
            <div class="feature">
                <h3>БЕЗОПАСНОСТЬ</h3>
                <p>Для нас превыше всего. Шоу должно приносить только хорошее впечатление.</p>
            </div>
            <div class="feature">
                <h3>НЕПОВТОРИМОСТЬ</h3>
                <p>Только настоящий огонь, только настоящие эмоции!</p>
            </div>
            <div class="feature">
                <h3>ВПЕЧАТЛЕНИЯ</h3>
                <p>Вы сами принимаете участие в программе, получаете впечатления и тепло не только от торжества и сказанных слов, но и от нашего реквизита!</p>
            </div>
            <div class="feature">
                <h3>ПОД КЛЮЧ</h3>
                <p>Подбор музыки, места, проведение, сюрприз с нас. Мы работаем, Вы отдыхаете!</p>
            </div>
        </div>
    </div>
</section>

<!-- Услуги -->
<section id="services">
    <div class="services">
        <div class="services_title">
            <h1>Услуги</h1>
        </div>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <div class="col">
                <div class="card">
                    <img src="{{ asset('images/heavysmoke.jpg') }}" class="card-img-top" alt="Тяжелый дым">
                    <div class="card-body">
                        <h5 class="card-title">Тяжелый дым</h5>
                        <p class="card-text">Окунуться в сказочную атмосферу поможет тяжелый дым. Жених приглашает невесту на первый танец, запускается нежная музыка, и нашу пару окутывает облако дыма, подчеркивая важность момента и романтику происходящего.</p>
                        <p class="card-price">11 000 р.</p>
                        <div class="d-flex flex-column gap-2 mt-auto">
                            <a href="{{ route('show.detail') }}" class="btn btn-outline-dark">Подробнее</a>
                            <a href="#application" class="btn btn-primary mt-0">Забронировать</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <img src="{{ asset('images/Pyrotechnicpinwheel.jpg') }}" class="card-img-top" alt="Пиротехническая вертушка">
                    <div class="card-body">
                        <h5 class="card-title">Пиротехническая вертушка</h5>
                        <p class="card-text">Шоу подойдет для первого танца, поздравления, сюрприза, эффектное завершение концерта и праздничного вечера!</p>
                        <p class="card-price">4 500 р.</p>
                        <div class="d-flex flex-column gap-2 mt-auto">
                            <a href="{{ route('show.detail') }}" class="btn btn-outline-dark">Подробнее</a>
                            <a href="#application" class="btn btn-primary mt-0">Забронировать</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <img src="{{ asset('images/fireshow.jpg') }}" class="card-img-top" alt="Огненное шоу">
                    <div class="card-body">
                        <h5 class="card-title">Огненное шоу</h5>
                        <p class="card-text">Огненное шоу — выступление артистов оригинального жанра с исполнением трюков кручения огненного реквизита под музыкальное сопровождение. Красота, динамика, драйв собирается в единое целое и наполняет вечер яркими впечатлениями.</p>
                        <p class="card-price">12 000 р.</p>
                        <div class="d-flex flex-column gap-2 mt-auto">
                            <a href="{{ route('show.detail') }}" class="btn btn-outline-dark">Подробнее</a>
                            <a href="#application" class="btn btn-primary mt-0">Забронировать</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--форма бронирования-->
<section id="application">
    <div class="application">
        <div class="application_title">
            <h1>Бронирование</h1>
            <form method="POST" action="{{ route('orders.store') }}" style="height: auto; text-align: left;">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label p-0 mb-1">Ваше ФИО</label>
                    <input type="text" class="form-control" id="name" name="full_name"
                        value="{{ auth()->user()->name ?? '' }}" required placeholder="Введите ваше ФИО">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label p-0 mb-1">Номер телефона</label>
                    <input type="tel" class="form-control" id="phone" name="phone"
                        value="{{ auth()->user()->phone ?? '' }}" required placeholder="+7 (XXX) XXX-XX-XX">
                </div>
                <div class="mb-3">
                    <label for="show_id" class="form-label p-0 mb-1">Шоу-программа</label>
                    <select class="form-select p-2" id="show_id" name="show_id" required style="color: #353535; font-size: 16px;">
                        <option value="">Выберите мероприятие</option>
                        <option value="1">Тяжелый дым — 11 000 р.</option>
                        <option value="2">Пиротехническая вертушка — 4 500 р.</option>
                        <option value="3">Огненное шоу — 12 000 р.</option>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="event_date" class="form-label p-0 mb-1">Дата и время</label>
                        <input type="datetime-local" class="form-control" id="event_date" name="event_date" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="address" class="form-label p-0 mb-1">Адрес площадки</label>
                        <input type="text" class="form-control" id="address" name="address" required placeholder="Город, улица, площадка">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label p-0 mb-2 d-block">Дополнительные услуги:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="extras[]" value="1" id="extra1">
                        <label class="form-check-label text-light" for="extra1">Пиротехнические фонтаны (+3 000 р.)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="extras[]" value="2" id="extra2">
                        <label class="form-check-label text-light" for="extra2">Огненные буквы / сердце (+4 500 р.)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="extras[]" value="3" id="extra3">
                        <label class="form-check-label text-light" for="extra3">Цветной дневной дым (+2 000 р.)</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Отправить заявку</button>
            </form>
        </div>
    </div>
</section>

<!-- Отзывы -->
<section id="review">
    <div class="review">
        <div class="review_title">
            <h1>Отзывы</h1>
        </div>
        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="profpic">
                        <img src="{{ asset('images/profpic1.png') }}" class="d-block w-100" alt="Алина Соколова">
                    </div>
                    <div class="carousel-caption">
                        <h5>Алина Соколова</h5>
                        <h5>★★★★★</h5>
                        <p>Заказывали фаер-шоу на свадьбу — гости в восторге! Всё ярко, безопасно и очень красиво. Спасибо за праздник!</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="profpic">
                        <img src="{{ asset('images/profpic2.png') }}" class="d-block w-100" alt="Игорь Морозов">
                    </div>
                    <div class="carousel-caption">
                        <h5>Игорь Морозов</h5>
                        <h5>★★★★★</h5>
                        <p>День рождения удался на все 100%. Огненное шоу было главным сюрпризом. Профессионалы своего дела. Рекомендую!</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="profpic">
                        <img src="{{ asset('images/profpic3.png') }}" class="d-block w-100" alt="Валерий Симонов">
                    </div>
                    <div class="carousel-caption">
                        <h5>Валерий Симонов</h5>
                        <h5>★★★★★</h5>
                        <p>Компания супер! Устроили настоящее шоу для дочки на 7 лет. Все дети и взрослые были под впечатлением. Спасибо!</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Предыдущий</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Следующий</span>
            </button>
        </div>
    </div>
</section>

<!-- Контакты -->
<section id="contacts">
    <div class="contacts">
        <div class="contacts_title">
            <h1>Контакты</h1>
        </div>
        <div class="contacts-wrapper">
            <div class="contacts-content">
                <div class="contact-item">
                    <div class="contact-label">Телефон</div>
                    <div class="contact-value">+7 (913) 702-21-12</div>
                </div>
                <div class="contact-item">
                    <div class="contact-label">Email</div>
                    <div class="contact-value">pirospeziyao@gmail.com</div>
                </div>
                <div class="contact-item">
                    <div class="contact-label">Адрес</div>
                    <div class="contact-value">село Ленинское, мкр Олимп, 40A, Новосибирск</div>
                </div>
                <div class="contact-item">
                    <div class="contact-label">Социальные сети</div>
                    <div class="social-images">
                        <img src="{{ asset('images/icons8-vk-50.png') }}" alt="ВКонтакте">
                        <a href="https://vk.com" target="_blank">ВКонтакте</a>
                    </div>
                </div>
            </div>
            <div class="map-section">
                <div class="map-container">
                    <div class="map-placeholder">
                       <iframe src="https://yandex.ru/map-widget/v1/?ll=82.866021%2C54.831689&amp;mode=search&amp;ol=geo&amp;ouri=ymapsbm1%3A%2F%2Fgeo%3Fdata%3DCgo0NjIzODU3NTMzEpoB0KDQvtGB0YHQuNGPLCDQndC-0LLQvtGB0LjQsdC40YDRgdC60LjQuSDRgNCw0LnQvtC9LCDQnNC-0YDRgdC60L7QuSDRgdC10LvRjNGB0L7QstC10YIsINGB0LXQu9C-INCb0LXQvdC40L3RgdC60L7QtSwg0LzQuNC60YDQvtGA0LDQudC-0L0g0J7Qu9C40LzQvywgNDDQkCIKDUi7pUIVklNbQg%2C%2C&amp;z=19.02" width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

