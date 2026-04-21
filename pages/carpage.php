<?
if (isset($_GET['id'])) {
    $car = $connect->query("SELECT t1.*, t3.name AS brend, t3.id AS brend_id, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id WHERE t1.id=" . $_GET['id'] . "")->fetch();
    $fuel = $connect->query("SELECT * FROM `fuel` WHERE `id`='" . $car['fuel_id'] . "'")->fetch()['name'];
    $body = $connect->query("SELECT * FROM `body` WHERE `id`='" . $car['body_id'] . "'")->fetch()['name'];

    if (!$car) {
        include('pages/404.php');
        return;
    }
} else {
    include('pages/404.php');
    return;
}

if (isset($_POST['request'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $connect->query("INSERT INTO `request`(`name`, `phone`, `model_id`) VALUES ('$name','$phone','" . $car['model_id'] . "')");
    echo '<script>document.location.href="?page=carpage&id=' . $car['id'] . '";</script>';
}

if (isset($_POST['test_drive'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $date = $_POST['data'];
    $model = $connect->query("SELECT * FROM `model` WHERE `id`=" . $_POST['model'])->fetch()['id'];

    $connect->query("INSERT INTO `drive`(`name`, `phone`, `date`, `model_id`, `user_id`, `status`) VALUES ('$name','$phone','$date','$model', '" . $user['id'] . "', '1')");
    echo '<script>document.location.href="?page=carpage&id=' . $car['id'] . '"";</script>';
}
?>

<!-- modal -->
<div class="modal_container modal-test-drive" id="modal-test-drive">
    <form method="post" class="modal">
        <p class="title">Тест-драйв</p>
        <div class="input-label-gray">
            <label for="name">Имя</label>
            <input type="text" name="name" id="name" value="<?= $user['name'] ?? '' ?>" required placeholder="Иван" maxlength="50">
        </div>
        <div class="input-label-gray">
            <label for="phone">Телефон</label>
            <input type="tel" name="phone" id="phone" value="<?= $user['phone'] ?? '' ?>" required placeholder="+7 (000) 000-00-00" minlength="18" maxlength="18">
        </div>
        <div class="input-label-gray">
            <label for="brend">Автомобиль</label>
            <div class="select_container">
                <select name="brend" id="brend" required onchange="home_search_model(this, 'model', 1)">
                    <option value="">Марка</option>
                    <?
                    foreach ($connect->query("SELECT * FROM `brend`") as $item) { ?>
                        <option value="<?= $item['id'] ?>" <?= ($car['brend_id'] == $item['id']) ? "selected" : "" ?>><?= $item['name'] ?></option>
                    <? } ?>
                </select>
            </div>
            <div class="select_container">
                <select name="model" id="model" required>
                    <option value="">Модель</option>
                    <?
                    foreach (($connect->query("SELECT * FROM model WHERE `brend_id`=" . $car['brend_id'])) as $item) { ?>
                        <option value="<?= $item['id'] ?>" <?= ($car['model_id'] == $item['id']) ? "selected" : "" ?>><?= $item['model'] ?></option>
                    <? } ?>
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

<!-- modal -->
<div class="modal_container modal-request" id="modal-request">
    <form method="post" class="modal">
        <p class="title">Забронировать</p>
        <div class="input-label-gray">
            <label for="name">Имя</label>
            <input type="text" name="name" id="name" value="<?= $user['name'] ?? '' ?>" required placeholder="Иван" maxlength="50">
        </div>
        <div class="input-label-gray">
            <label for="phone">Телефон</label>
            <input type="tel" name="phone" id="phone" value="<?= $user['phone'] ?? '' ?>" required placeholder="+7 (000) 000-00-00" minlength="18" maxlength="18">
        </div>
        <div class="btns">
            <input type="submit" name="request" class="btn red" value="Отправить">
        </div>
        <svg class="close_btn close_abs" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 18L12 12M12 12L6 6M12 12L18 6M12 12L6 18" stroke="#666872" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </form>
</div>
<!-- modal -->

<div class="road_content container mt-80">
    <div class="road_stroke">
        <a href="?page=home" class="nav-gray">Главная</a>
        <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="6.4453" y1="0.852389" x2="0.445304" y2="12.6024" stroke="black" stroke-opacity="0.5" />
        </svg>
        <a href="?page=catalog" class="nav-gray">Каталог</a>
        <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="6.4453" y1="0.852389" x2="0.445304" y2="12.6024" stroke="black" stroke-opacity="0.5" />
        </svg>
        <a href="?page=catalog&c=<?= $car['brend_id'] ?>" class="nav-gray"><?= $car['brend'] ?></a>
        <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="6.4453" y1="0.852389" x2="0.445304" y2="12.6024" stroke="black" stroke-opacity="0.5" />
        </svg>
        <p class="nav-active"><?= $car['model'] ?></p>
    </div>
    <div class="content carpage-popular">
        <div class="carpage">
            <div class="image_block">
                <?
                $img_list = array_splice(scandir($car['image']), 2);
                ?>
                <img src="<?= $car['image'] . $img_list[0] ?>" alt="" class="main_img">
                <div class="img_slider">
                    <button class="slider_btn prev" disabled>
                        <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 7L1 4L4 1" stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <div class="img_overflow">
                        <div class="img_items">
                            <?
                            for ($i = 0; $i < count($img_list); $i++) { ?>
                                <img src="<?= $car['image'] . $img_list[$i] ?>" alt="" onclick="document.querySelector('.main_img').src = this.src">
                            <? } ?>
                        </div>
                    </div>
                    <button class="slider_btn next">
                        <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L4 4L1 7" stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="car_info">
                <div class="car_name_fav">
                    <div class="car_name">
                        <p class="brend"><?= $car['brend'] ?></p>
                        <p class="model"><?= $car['model'] ?></p>
                    </div>
                    <?
                    if (isset($_SESSION['user']) && $connect->query("SELECT * FROM `favorite` WHERE `product_id`=" . $car['id'] . " AND `user_id`=" . $user['id'] . "")->rowCount() > 0) {
                        $fav = true;
                    } else {
                        $fav = false;
                    } ?>
                    <div class="fav_btn <?= $fav ? "active" : "" ?>" onclick="<?= isset($_SESSION['user']) ? "fav_btn(this, " . $car['id'] . ", true)" : "document.location.href='?page=login'" ?>">
                        <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.56348 4.89688C7.67459 0.46325 1.06348 0.935472 1.06348 6.60217C1.06348 12.2689 9.56348 16.9912 9.56348 16.9912C9.56348 16.9912 18.0635 12.2689 18.0635 6.60217C18.0635 0.935472 11.4524 0.46325 9.56348 4.89688Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <p class="text"><?= $fav ? "В избранном" : "В избранное" ?></p>
                    </div>
                </div>
                <div class="price-btn">
                    <div class="price_block">
                        <p class="title">Цена</p>
                        <p class="price"><?= number_format($car['price'], 0, '.', ' ') ?> ₽</p>
                    </div>
                    <div class="btns">
                        <button class="btn red" onclick="<?= isset($_SESSION['user']) ? "Modal_open('modal-request')" : "document.location.href='?page=login'" ?>">Забронировать</button>
                        <button class="btn darkblue" onclick="<?= isset($_SESSION['user']) ? "Modal_open('modal-test-drive')" : "document.location.href='?page=login'" ?>">Тест-драйв</button>
                    </div>
                </div>
                <div class="line"></div>
                <div class="car_specs">
                    <h2>Характеристики</h2>
                    <div class="specs_content">
                        <div class="item">
                            <p class="title">Год выпуска</p>
                            <p class="value"><?= $car['date'] ?></p>
                        </div>
                        <div class="item">
                            <p class="title">Объем</p>
                            <p class="value"><?= str_replace('.', ',', $car['volume']) ?> л.</p>
                        </div>
                        <div class="item">
                            <p class="title">Кузов</p>
                            <p class="value"><?= $body ?></p>
                        </div>
                        <div class="item">
                            <p class="title">Мощность</p>
                            <p class="value"><?= $car['power'] ?> л.с.</p>
                        </div>
                        <div class="item">
                            <p class="title">Цвет</p>
                            <p class="value"><?= $car['color'] ?></p>
                        </div>
                        <div class="item">
                            <p class="title">Топливо</p>
                            <p class="value"><?= $fuel ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="popular_cars">
            <h2>Вам также могут понравиться</h2>
            <div class="cars_list">
                <?
                foreach ($connect->query("SELECT t1.*, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id WHERE t1.id!=" . $car['id'] . " ORDER BY RAND() LIMIT 3") as $car) { ?>
                    <div class="car_item" onclick="document.location.href='?page=carpage&id=<?= $car['id'] ?>'">
                        <img src="<?= $car['image'] . scandir($car['image'])[2] ?>" alt="">
                        <div class="car_text">
                            <div class="brend-model">
                                <p class="brend text-nowrap" <?= strlen($car['brend']) > 30 ? "title='" . $car['brend'] . "'" : "" ?>><?= $car['brend'] ?></p>
                                <p class="model text-nowrap" <?= strlen($car['model']) > 30 ? "title='" . $car['model'] . "'" : "" ?>><?= $car['model'] ?></p>
                            </div>
                            <div class="car_specs">
                                <p><?= str_replace('.', ',', $car['volume']) ?> л. / <?= $car['power'] ?> л.с. / <?= $connect->query("SELECT * FROM `fuel` WHERE `id`='" . $car['fuel_id'] . "'")->fetch()['name'] ?></p>
                            </div>
                            <div class="price-btn">
                                <p class="price"><?= number_format($car['price'], 0, '.', ' ') ?> ₽</p>
                                <a href="?page=carpage&id=<?= $car['id'] ?>" class="btn">
                                    <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <?
                        if (isset($_SESSION['user'])) { ?>
                            <svg class="fav_btn" width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.9421 12.4285C12.5607 13.7387 11.0751 14.9332 9.5 16C7.92493 14.9332 6.43928 13.7387 5.0579 12.4285C3.99285 11.4086 2.96435 10.264 2.20615 9.08428C1.442 7.89693 1 6.74459 1 5.69476C1 2.55296 3.1658 1 5.2704 1C6.6236 1 7.91305 1.63212 8.84295 2.76908L9.5 3.57204L10.1562 2.76908C11.0827 1.63554 12.3747 1 13.7296 1C15.8342 1.00085 18 2.55382 18 5.69561C18 6.74459 17.558 7.89607 16.7938 9.08428C16.0357 10.2631 15.0072 11.4095 13.9421 12.4285Z" stroke-width="2" />
                            </svg>
                        <? } ?>
                    </div>
                <? } ?>
            </div>
            <button class="btn back_btn" onclick="document.location.href='?page=catalog'">
                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <p>Вернуться в каталог</p>
            </button>
        </div>
    </div>
</div>