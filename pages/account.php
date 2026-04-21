<?
if ($_SESSION['user']) { ?>
    <div class="road_content container mt-80">
        <div class="road_stroke">
            <a href="?page=home" class="nav-gray">Главная</a>
            <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="6.4453" y1="0.852389" x2="0.445304" y2="12.6024" stroke="black" stroke-opacity="0.5" />
            </svg>
            <p class="nav-active">Аккаунт</p>
        </div>
        <div class="content account_page">
            <!-- <div class="scroll_block"> -->
            <div class="saidbar">
                <label for="nav-1">
                    <input type="radio" name="nav" id="nav-1" <?= (!isset($_GET['c']) || $_GET['c'] == 'setting') ? "checked" : "" ?>>
                    <a href="?page=account&c=setting">Личные данные</a>
                </label>
                <label for="nav-2">
                    <input type="radio" name="nav" id="nav-2" <?= (isset($_GET['c']) && $_GET['c'] == 'favorite') ? "checked" : "" ?>>
                    <a href="?page=account&c=favorite">Избранное</a>
                </label>
                <label for="nav-3">
                    <input type="radio" name="nav" id="nav-3" <?= (isset($_GET['c']) && $_GET['c'] == 'drive') ? "checked" : "" ?>>
                    <a href="?page=account&c=drive">Тест-драйвы</a>
                </label>
            </div>
            <!-- </div> -->
            <div class="line"></div>
            <div class="account_content">
                <?
                if (!isset($_GET['c']) || $_GET['c'] == 'setting') {
                    if (isset($_POST['setting'])) {
                        $name = trim($_POST['name']);
                        $surname = trim($_POST['surname']);
                        $phone = $_POST['phone'];
                        $email = $_POST['email'];
                        $password_old = trim($_POST['password-old']);
                        $password_new = trim($_POST['password-new']);
                        $password_newR = trim($_POST['password-newR']);

                        $flag = true;

                        $error = [
                            '<p class="error">Введите данные</p>',
                            '<p class="error">Некорректный формат почты</p>',
                            '<p class="error">Данная почта уже зарегистрирована</p>',
                            '<p class="error">Неверный пароль</p>',
                            '<p class="error">Пароли не совпадают</p>'
                        ];
                    }
                ?>
                    <form method="post" class="account_setting">
                        <div class="account_personal">
                            <div class="input-label-gray">
                                <label for="name">Имя</label>
                                <input type="text" name="name" id="name" value="<?= $name ?? $user['name'] ?>" placeholder="Добавить" maxlength="50">
                            </div>
                            <div class="input-label-gray">
                                <label for="surname">Фамилия</label>
                                <input type="text" name="surname" id="surname" value="<?= $surname ?? $user['surname'] ?>" placeholder="Добавить" maxlength="50">
                            </div>
                            <div class="input-label-gray">
                                <label for="phone">Телефон</label>
                                <input type="tel" name="phone" id="phone" value="<?= $phone ?? $user['phone'] ?>" placeholder="Добавить" minlength="18" maxlength="18">
                            </div>
                            <div class="input-label-gray">
                                <label for="email">Почта</label>
                                <input type="text" name="email" id="email" value="<?= $email ?? $user['email'] ?>" placeholder="Добавить" maxlength="100">
                                <?
                                if (isset($_POST['setting'])) {
                                    if (empty($email)) {
                                        $flag = false;
                                        echo $error[0];
                                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                        $flag = false;
                                        echo $error[1];
                                    } elseif ($connect->query("SELECT * FROM `users` WHERE `email`='$email' AND `email`!='" . $user['email'] . "'")->rowCount() > 0) {
                                        $flag = false;
                                        echo $error[2];
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <div class="account_password">
                            <div class="input-label-gray">
                                <label>Смена пароля</label>
                                <input type="password" name="password-old" id="password-old" placeholder="Введите старый пароль" autocomplete="new-password" value="<?= $password_old ?? '' ?>" minlength="6" maxlength="50">
                                <?
                                if (isset($_POST['setting'])) {
                                    if (empty($password_old) && (!empty($password_new) || !empty($password_newR))) {
                                        $flag = false;
                                        echo $error[0];
                                    } elseif (!empty($password_old) && !password_verify($password_old, $user['password'])) {
                                        $flag = false;
                                        echo $error[3];
                                    }
                                }
                                ?>
                                <input type="password" name="password-new" id="password-new" placeholder="Введите новый пароль" value="<?= $password_new ?? '' ?>" minlength="6" maxlength="50">
                                <?
                                if (isset($_POST['setting'])) {
                                    if (empty($password_new) && (!empty($password_old) || !empty($password_newR))) {
                                        $flag = false;
                                        echo $error[0];
                                    }
                                }
                                ?>
                                <input type="password" name="password-newR" id="password-newR" placeholder="Повторите новый пароль" value="<?= $password_newR ?? '' ?>" minlength="6" maxlength="50">
                                <?
                                if (isset($_POST['setting'])) {
                                    if (empty($password_newR) && (!empty($password_old) || !empty($password_new))) {
                                        $flag = false;
                                        echo $error[0];
                                    } elseif ($password_new != $password_newR) {
                                        $flag = false;
                                        echo $error[4];
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <button type="submit" name="setting" class="btn red">Сохранить изменения</button>
                    </form>
                    <?
                    if (isset($_POST['setting'])) {
                        if ($flag) {
                            $pass = $password_new ? password_hash($password_new, PASSWORD_BCRYPT) : $user['password'];
                            $connect->query("UPDATE `users` 
                            SET
                            " . ($name ? "`name`='$name'," : "`name`=null,") . "
                            " . ($surname ? "`surname`='$surname'," : "`surname`=null,") . "
                            " . ($phone ? "`phone`='$phone'," : "`phone`=null,") . "
                            `email`='$email',
                            `password`='$pass'
                            WHERE `id`=" . $user['id'] . "");
                            echo '<script>document.location.href="?page=account"</script>';
                        }
                    }
                } elseif ($_GET['c'] == 'favorite') { ?>
                    <div class="favorite_content cars_list">
                        <?
                        $car_list = $connect->query("SELECT t1.*, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id JOIN `favorite` t4 ON t1.id=t4.product_id WHERE t4.user_id=" . $user['id'] . "");
                        if ($car_list->rowCount() == 0) { ?>
                            <div class="fav_empty">
                                <img src="assets/image/catalog/fav_icon.png" alt="">
                                <p>В избранном пока пусто</p>
                            </div>
                            <?
                        } else {
                            foreach ($car_list as $car) { ?>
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
                                    <svg class="fav_btn active" onclick="fav_btn(this, <?= $car['id'] ?>); event.stopPropagation();" width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M13.9421 12.4285C12.5607 13.7387 11.0751 14.9332 9.5 16C7.92493 14.9332 6.43928 13.7387 5.0579 12.4285C3.99285 11.4086 2.96435 10.264 2.20615 9.08428C1.442 7.89693 1 6.74459 1 5.69476C1 2.55296 3.1658 1 5.2704 1C6.6236 1 7.91305 1.63212 8.84295 2.76908L9.5 3.57204L10.1562 2.76908C11.0827 1.63554 12.3747 1 13.7296 1C15.8342 1.00085 18 2.55382 18 5.69561C18 6.74459 17.558 7.89607 16.7938 9.08428C16.0357 10.2631 15.0072 11.4095 13.9421 12.4285Z" stroke-width="2" />
                                    </svg>
                                </div>
                        <? }
                        }
                        ?>
                    </div>
                <? } elseif ($_GET['c'] == 'drive') { ?>
                    <div class="drive">
                        <?
                        if (isset($_GET['status'])) {
                            $connect->query("UPDATE `drive` SET `status`=3 WHERE `id`='" . $_GET['status'] . "'");
                            echo '<script>document.location.href="?page=account&c=drive"</script>';
                        }

                        $res = $connect->query("SELECT t1.*, t2.model, t3.name brend, t4.id car_id, t4.image FROM `drive` t1 JOIN `model` t2 ON t1.model_id=t2.id JOIN `brend` t3 ON t2.brend_id=t3.id JOIN `cars` t4 ON t2.id=t4.model_id WHERE t1.user_id=" . $user['id']);
                        if ($res->rowCount() > 0) {
                            foreach ($res as $item) { ?>
                                <div class="item">
                                    <div class="info">
                                        <div class="car_info" onclick="document.location.href='?page=carpage&id=<?= $item['car_id'] ?>'">
                                            <img src="<?= $item['image'] . scandir($item['image'])[2] ?>" alt="">
                                            <div class="brend-model">
                                                <p style="max-width: 160px;" class="brend text-nowrap" <?= strlen($item['brend']) > 30 ? "title='" . $item['brend'] . "'" : "" ?>><?= $item['brend'] ?></p>
                                                <p style="max-width: 160px;" class="model text-nowrap" <?= strlen($item['model']) > 30 ? "title='" . $item['model'] . "'" : "" ?>><?= $item['model'] ?></p>
                                            </div>
                                        </div>
                                        <div class="user_info">
                                            <div class="user_item">
                                                <p class="name">Имя</p>
                                                <p class="value text-nowrap" <?= strlen($item['name']) > 20 ? "title='" . $item['name'] . "'" : "" ?>><?= $item['name'] ?></p>
                                            </div>
                                            <div class="user_item">
                                                <p class="name">Дата и время</p>
                                                <p class="value"><?= date_format(date_create($item['date']), 'd.m.Y / H:i') ?></p>
                                            </div>
                                            <div class="user_item">
                                                <p class="name">Телефон</p>
                                                <p class="value"><?= $item['phone'] ?></p>
                                            </div>
                                            <div class="user_item">
                                                <p class="name">Адрес</p>
                                                <p class="value">ул. Московская, 20</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btns">
                                        <!-- <button class="btn">Изменить</button> -->
                                        <?
                                        if ($item['status'] == 1) { ?>
                                            <button class="btn red" onclick="document.location.href='?page=account&c=drive&status=<?= $item['id'] ?>'">Отменить</button>
                                        <? } elseif ($item['status'] == 2) { ?>
                                            <p>Завершен</p>
                                        <? } else { ?>
                                            <p>Отменено</p>
                                        <? } ?>
                                    </div>
                                </div>
                            <? }
                        } else { ?>
                            <p style="font-size: 20px;">Здесь пока нет записей</p>
                        <? } ?>
                    </div>
                <? } else {
                    echo '<script>document.location.href="?page=account&c=setting"</script>';
                } ?>
            </div>
        </div>
    </div>
<? } else {
    include('pages/403.php');
}
?>