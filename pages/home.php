<?
if (isset($_POST['test_drive'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $date = $_POST['data'];
    $model = $connect->query("SELECT * FROM `model` WHERE `id`=" . $_POST['model'])->fetch()['id'];

    $connect->query("INSERT INTO `drive`(`name`, `phone`, `date`, `model_id`, `user_id`, `status`) VALUES ('$name','$phone','$date','$model', '" . $user['id'] . "', '1')");
    echo '<script>document.location.href="?page=home";</script>';
}
?>

<!-- modal -->
<div class="modal_container modal-test-drive" id="modal-test-drive">
    <form method="post" class="modal">
        <p class="title">Тест-драйв</p>
        <div class="input-label-gray">
            <label for="name">Имя</label>
            <input type="text" name="name" id="name" required placeholder="Иван" maxlength="50">
        </div>
        <div class="input-label-gray">
            <label for="phone">Телефон</label>
            <input type="tel" name="phone" id="phone" required placeholder="+7 (000) 000-00-00" minlength="18" maxlength="18">
        </div>
        <div class="input-label-gray">
            <label for="brend">Автомобиль</label>
            <div class="select_container">
                <select name="brend" id="brend" required onchange="home_search_model(this, 'model', 1)">
                    <option value="">Марка</option>
                    <?
                    foreach ($connect->query("SELECT * FROM `brend`") as $item) { ?>
                        <option value="<?= $item['id'] ?>"><?= $item['name'] ?></option>
                    <? } ?>
                </select>
            </div>
            <div class="select_container">
                <select name="model" id="model" required>
                    <option value="">Модель</option>
                </select>
            </div>
        </div>
        <div class="input-label-gray">
            <label for="data">Дата и время</label>
            <input type="datetime-local" name="data" id="data" min="<?= date('Y-m-d H:i') ?>" required onchange="date_change(this)">
            <p style="display: none;" class="error">Мы работает с 8:00 до 20:00</p>
        </div>
        <div class="btns">
            <input type="submit" name="test_drive" class="btn red" value="Отправить">
        </div>
        <svg class="close_btn close_abs" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 18L12 12M12 12L6 6M12 12L18 6M12 12L6 18" stroke="#666872" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </form>
</div>
<!-- modal -->

<!-- banner -->
<div class="banner_fon">
    <div class="banner container">
        <div class="banner_text">
            <h1>Роскошь на дороге — Ваш <span class="red">стиль!</span></h1>
            <a href="?page=catalog" class="btn" onclick="document.location.href='?page=catalog'">
                <p>в каталог</p>
                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>

        <div class="banner_bgtext">
            <div class="content">
                <img src="assets/image/banner/BMW.svg" alt="">
                <img src="assets/image/banner/PORSCHE.svg" alt="">
                <img src="assets/image/banner/Audi.svg" alt="">
            </div>
        </div>

        <div class="banner_img">
            <img src="assets/image/banner/image1-1.png" alt="" class="audi">
            <img src="assets/image/banner/image2-2.png" alt="" class="img_hidden porsche">
            <img src="assets/image/banner/image3-3.png" alt="" class="img_hidden bmw">
        </div>

        <div class="banner_radio">
            <input type="radio" name="radio" id="r-1" checked>
            <label for="r-1"><span></span></label>
            <input type="radio" name="radio" id="r-2">
            <label for="r-2"><span></span></label>
            <input type="radio" name="radio" id="r-3">
            <label for="r-3"><span></span></label>
        </div>

        <div class="banner_scroll">
            <button class="scroll_btn left" disabled>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.90997 19.9201L15.43 13.4001C16.2 12.6301 16.2 11.3701 15.43 10.6001L8.90997 4.08008" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <button class="scroll_btn right">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.90997 19.9201L15.43 13.4001C16.2 12.6301 16.2 11.3701 15.43 10.6001L8.90997 4.08008" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
</div>
<!-- banner -->

<!-- search -->
<div class="search container">
    <div class="item brend">
        <p>Бренд</p>
        <select name="brend" onchange="home_search_model(this, 'model_search')">
            <option value="" selected>Все бренды</option>
            <?
            foreach (($connect->query("SELECT * FROM brend")) as $item) { ?>
                <option value="<?= $item['id'] ?>"><?= $item['name'] ?></option>
            <? } ?>
        </select>
    </div>
    <div class="item model">
        <p>Модель</p>
        <select name="model" id="model_search">
            <option value="" selected>Все модели</option>
        </select>
    </div>
    <div class="item body">
        <p>Кузов</p>
        <select name="body">
            <option value="" selected>Любой</option>
            <?
            foreach (($connect->query("SELECT * FROM body")) as $item) { ?>
                <option value="<?= $item['id'] ?>"><?= $item['name'] ?></option>
            <? } ?>
        </select>
    </div>
    <button class="search_btn" onclick="home_search()">
        <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13 13.5L19 19.5M8 15.5C4.13401 15.5 1 12.366 1 8.5C1 4.63401 4.13401 1.5 8 1.5C11.866 1.5 15 4.63401 15 8.5C15 12.366 11.866 15.5 8 15.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>
</div>
<!-- search -->

<!-- brends -->
<div class="brends container">
    <div class="title">
        <h2>Бренды</h2>
        <div class="line"></div>
    </div>
    <div class="scroll">
        <div class="brend_content">
            <div class="item item_1" onclick="document.location.href='?page=catalog&c=4'"></div>
            <div class="item item_2" onclick="document.location.href='?page=catalog&c=5'"></div>
            <div class="item item_3" onclick="document.location.href='?page=catalog&c=2'"></div>
            <div class="item item_4" onclick="document.location.href='?page=catalog&c=3'"></div>
            <div class="item item_5" onclick="document.location.href='?page=catalog&c=1'"></div>
            <div class="item item_6" onclick="document.location.href='?page=catalog&c=6'"></div>
        </div>
    </div>
</div>
<!-- brends -->

<!-- popular -->
<div class="popular">
    <div class="title">
        <h2>Популярные модели</h2>
        <div class="line"></div>
    </div>
    <div class="popular_content">
        <div class="filter">
            <?
            foreach ($connect->query("SELECT DISTINCT t1.id, t1.name FROM body t1 JOIN cars t2 ON t1.id=t2.body_id LIMIT 4") as $index => $item) { ?>
                <input type="radio" name="filter" id="filter-<?= $index + 1 ?>" value="<?= $item['id'] ?>" <?= $index == 0 ? "checked" : "" ?> onchange="home_popular(this)">
                <label for="filter-<?= $index + 1 ?>"><?= $item['name'] ?></label>
            <? } ?>
        </div>
        <div class="cards" id="home-popular">
            <?
            foreach ($connect->query("SELECT t1.*, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id WHERE t1.body_id=1 LIMIT 3") as $car) { ?>
                <div class="card">
                    <img src="<?= $car['image'] . scandir($car['image'])[2] ?>" alt="">
                    <div class="card_content">
                        <div class="brend-model">
                            <p class="brend text-nowrap" <?= strlen($car['brend']) > 30 ? "title='" . $car['brend'] . "'" : "" ?>><?= $car['brend'] ?></p>
                            <p class="model text-nowrap" <?= strlen($car['model']) > 30 ? "title='" . $car['model'] . "'" : "" ?>><?= $car['model'] ?></p>
                        </div>
                        <div class="right_block">
                            <div class="specs">
                                <div class="item">
                                    <p class="name">Мощность:</p>
                                    <p class="value"><?= $car['power'] ?> л.с.</p>
                                </div>
                                <div class="item">
                                    <p class="name">Объем:</p>
                                    <p class="value"><?= str_replace('.', ',', $car['volume']) ?> л.</p>
                                </div>
                                <div class="item">
                                    <p class="name">Топливо:</p>
                                    <p class="value"><?= $connect->query("SELECT * FROM `fuel` WHERE `id`='" . $car['fuel_id'] . "'")->fetch()['name'] ?></p>
                                </div>
                            </div>
                            <p class="price"><?= number_format($car['price'], 0, '.', ' ') ?> ₽</p>
                            <a href="?page=carpage&id=<?= $car['id'] ?>" class="btn">
                                <p>Подробнее</p>
                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            <? } ?>
            <a href="?page=catalog&c3=1" class="btn catalog_btn">
                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </div>
</div>
<!-- popular -->

<!-- advantages -->
<div class="adv container">
    <div class="title-1">
        <div class="title">
            <h2>Наш сервис</h2>
            <div class="line"></div>
        </div>
        <p>Мы предлагаем лучшие услуги для вас, чтобы вы могли насладиться всеми преимуществами владения премиальным автомобилем.</p>
    </div>
    <div class="adv_content">
        <div class="item">
            <img src="assets/image/advantages/icon1.svg" alt="">
            <p class="name">Продажа и Покупка</p>
            <p class="text">Мы специализируемся на продаже и покупке элитных автомобилей от ведущих мировых производителей.</p>
        </div>
        <div class="item">
            <img src="assets/image/advantages/icon2.svg" alt="">
            <p class="name">Удобная Оплата</p>
            <p class="text">Мы предлагаем гибкие условия оплаты, включая кредитование, чтобы сделать процесс максимально комфортным.</p>
        </div>
        <div class="item">
            <img src="assets/image/advantages/icon3.svg" alt="">
            <p class="name">Простота и Удобство</p>
            <p class="text">От первого посещения до момента, когда вы получите ключи, мы обеспечиваем поддержку на каждом этапе.</p>
        </div>
    </div>
</div>
<!-- advantages -->

<!-- test drive -->
<div class="test-drive">
    <img src="assets/image/test_drive/image.png" alt="">
    <div class="content">
        <h2>Испытайте роскошь в движении</h2>
        <p class="text">Заполните форму, и наши менеджеры свяжутся с вами, чтобы организовать тест-драйв.</p>
        <?
        if (!isset($_SESSION['user'])) { ?>
            <button class="btn" onclick="document.location.href='?page=login'">
                <p>Записаться</p>
                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        <? } else { ?>
            <button class="btn" onclick="Modal_open('modal-test-drive')">
                <p>Записаться</p>
                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        <? } ?>
    </div>
</div>
<!-- test drive -->

<!-- question -->
<div class="question container mt-130">
    <div class="title">
        <h2>Популярные вопросы </h2>
        <div class="line"></div>
    </div>
    <div class="question_content">
        <hr>
        <div class="question_item">
            <div class="item_title">
                <p class="text">Какие марки автомобилей представлены в вашем автосалоне?</p>
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="13" width="4" height="30" rx="2" fill="#100E34" />
                    <rect y="17" width="4" height="30" rx="2" transform="rotate(-90 0 17)" fill="#100E34" />
                </svg>
            </div>
            <p class="text-2">Наш премиальный автосалон предлагает эксклюзивные модели ведущих мировых брендов, таких как Mercedes-Benz, BMW, Audi, Porsche и других. Мы тщательно отбираем автомобили, чтобы гарантировать высочайшее качество и соответствие стандартам премиум-класса.</p>
        </div>
        <hr>
        <div class="question_item">
            <div class="item_title">
                <p class="text">Можно ли приобрести автомобиль в кредит или рассрочку?</p>
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="13" width="4" height="30" rx="2" fill="#100E34" />
                    <rect y="17" width="4" height="30" rx="2" transform="rotate(-90 0 17)" fill="#100E34" />
                </svg>
            </div>
            <p class="text-2">Да, мы сотрудничаем с ведущими банками и финансовыми организациями, чтобы предложить нашим клиентам выгодные условия кредитования и рассрочки. Наши менеджеры помогут подобрать оптимальную программу, учитывая ваши пожелания и финансовые возможности.</p>
        </div>
        <hr>
        <div class="question_item">
            <div class="item_title">
                <p class="text">Предоставляется ли гарантия на автомобили?</p>
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="13" width="4" height="30" rx="2" fill="#100E34" />
                    <rect y="17" width="4" height="30" rx="2" transform="rotate(-90 0 17)" fill="#100E34" />
                </svg>
            </div>
            <p class="text-2">Все автомобили, представленные в нашем салоне, проходят тщательную проверку и сертификацию. Мы предоставляем официальную гарантию от производителя, а также дополнительные гарантийные программы в зависимости от модели и года выпуска.</p>
        </div>
        <hr>
        <div class="question_item">
            <div class="item_title">
                <p class="text">Есть ли возможность тест-драйва перед покупкой?</p>
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="13" width="4" height="30" rx="2" fill="#100E34" />
                    <rect y="17" width="4" height="30" rx="2" transform="rotate(-90 0 17)" fill="#100E34" />
                </svg>
            </div>
            <p class="text-2">Конечно! Мы предлагаем возможность тест-драйва понравившегося автомобиля, чтобы вы могли оценить его характеристики, комфорт и управляемость. Для записи на тест-драйв свяжитесь с нашим менеджером.</p>
        </div>
        <hr>
        <div class="question_item">
            <div class="item_title">
                <p class="text">Можно ли заказать автомобиль с индивидуальной комплектацией?</p>
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="13" width="4" height="30" rx="2" fill="#100E34" />
                    <rect y="17" width="4" height="30" rx="2" transform="rotate(-90 0 17)" fill="#100E34" />
                </svg>
            </div>
            <p class="text-2">Да, мы предоставляем услугу индивидуального заказа автомобиля с учетом ваших предпочтений по комплектации, цвету, интерьеру и дополнительным опциям. Сроки поставки и стоимость уточняются у менеджера.</p>
        </div>
        <hr>
    </div>
</div>
<!-- question -->