<?
try {
    $connect = new PDO("mysql:host=localhost;dbname=drive_elite", 'root', '');
} catch (PDOException $e) {
    die($e);
}

$search = $_POST['search'];
$i = 0;
if ($_POST['page_name'] == 'cars') {
    foreach ($connect->query("SELECT t1.*, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id WHERE t3.name LIKE '%$search%' OR t2.model LIKE '%$search%'") as $car) { ?>
        <div class="car_item" onclick="document.location.href='?p=cars&c=carpage&id=<?= $car['id'] ?>'">
            <img src="<?= $car['image'] ?>image_01.png" alt="">
            <div class="car_text">
                <div class="brend-model">
                    <p class="brend"><?= $car['brend'] ?></p>
                    <p class="model"><?= $car['model'] ?></p>
                </div>
                <div class="car_specs">
                    <p><?= str_replace('.', ',', $car['volume']) ?> л. / <?= $car['power'] ?> л.с. / <?= $connect->query("SELECT * FROM `fuel` WHERE `id`='" . $car['fuel_id'] . "'")->fetch()['name'] ?></p>
                </div>
                <div class="price-btn">
                    <p class="price"><?= number_format($car['price'], 0, '.', ' ') ?> ₽</p>
                    <a href="?p=cars&c=carpage&id=<?= $car['id'] ?>" class="btn">
                        <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    <? $i++;
    }
} elseif ($_POST['page_name'] == 'cat') {
    foreach ($connect->query("SELECT * FROM `body` WHERE `name` LIKE '%$search%'") as $item) { ?>
        <div class="list_item">
            <p class="name"><?= $item['name'] ?></p>
            <div class="btns">
                <button class="btn darkblue" onclick="Modal_open('modal-edit', 1, <?= $item['id'] ?>, this); Modal_form('modal-edit')">Редактировать</button>
                <button class="btn red" onclick="Modal_open('modal-del', 2, <?= $item['id'] ?>, this);">Удалить</button>
            </div>
        </div>
    <? $i++;
    }
} elseif ($_POST['page_name'] == 'users') {
    foreach ($connect->query("SELECT * FROM `users` WHERE `role`!=2 AND (`name` LIKE '%$search%' OR `surname` LIKE '%$search%' OR `email` LIKE '%$search%')") as $item) {
    ?>
        <div class="list_item">
            <div class="list_info">
                <div class="list_title_info">
                    <p class="title_name">Имя</p>
                    <p class="info_value"><?= $item['name'] ?? "Не добавлено" ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Фамилия</p>
                    <p class="info_value"><?= $item['surname'] ?? "Не добавлено" ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Почта</p>
                    <p class="info_value"><?= $item['email'] ?></p>
                </div>
            </div>
            <div class="btns">
                <?
                if ($item['role'] == 1) { ?>
                    <a href="?p=users<?= $search ? "&search=$search" : "" ?>&block=<?= $item['id'] ?>" class="btn red">Заблокировать</a>
                <? } elseif ($item['role'] == 3) { ?>
                    <a href="?p=users<?= $search ? "&search=$search" : "" ?>&unblock=<?= $item['id'] ?>" class="btn darkblue">Разблокировать</a>
                <? } ?>
            </div>
        </div>
    <? $i++;
    }
} elseif ($_POST['page_name'] == 'request') {
    foreach ($connect->query("SELECT t1.*, t2.model, t3.name brend FROM `request` t1 JOIN `model` t2 ON t1.model_id=t2.id JOIN `brend` t3 ON t2.brend_id=t3.id WHERE (t1.name LIKE '%$search%' OR t1.phone LIKE '%$search%' OR t2.model LIKE '%$search%' OR t3.name LIKE '%$search%') AND t1.status=" . $_POST['dop_param'] . "") as $item) {
    ?>
        <div class="list_item">
            <div class="list_info list_users">
                <div class="list_title_info">
                    <p class="title_name">Имя</p>
                    <p class="info_value"><?= $item['name'] ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Телефон</p>
                    <p class="info_value"><?= $item['phone'] ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Марка</p>
                    <p class="info_value"><?= $item['brend'] ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Модель</p>
                    <p class="info_value"><?= $item['model'] ?></p>
                </div>
            </div>
            <div class="btns">
                <?
                if ($item['status'] == 2) { ?>
                    <button onclick="document.location.href='?p=request&status=<?= $_POST['dop_param'] ?><?= $search ? '&search=' . $search : '' ?>&id=<?= $item['id'] ?>&status_edit=3'" class="btn red">Отклонить</button>
                <? } elseif ($item['status'] == 3) { ?>
                    <button onclick="document.location.href='?p=request&status=<?= $_POST['dop_param'] ?><?= $search ? '&search=' . $search : '' ?>&id=<?= $item['id'] ?>&status_edit=2'" class="btn darkblue">Принять</button>
                <? } else { ?>
                    <button onclick="document.location.href='?p=request&status=<?= $_POST['dop_param'] ?><?= $search ? '&search=' . $search : '' ?>&id=<?= $item['id'] ?>&status_edit=2'" class="btn darkblue">Принять</button>
                    <button onclick="document.location.href='?p=request&status=<?= $_POST['dop_param'] ?><?= $search ? '&search=' . $search : '' ?>&id=<?= $item['id'] ?>&status_edit=3'" class="btn red">Отклонить</button>
                <? } ?>
            </div>
        </div>
    <? $i++;
    }
} elseif ($_POST['page_name'] == 'drive') {
    foreach ($connect->query("SELECT t1.*, t2.model, t3.name brend, t4.id car_id FROM `drive` t1 JOIN `model` t2 ON t1.model_id=t2.id JOIN `brend` t3 ON t2.brend_id=t3.id JOIN `cars` t4 ON t2.id=t4.model_id WHERE (t1.name LIKE '%$search%' OR t1.phone LIKE '%$search%' OR t2.model LIKE '%$search%' OR t3.name LIKE '%$search%' OR t1.date LIKE '%$search%') AND t1.status=" . $_POST['dop_param']) as $item) { ?>
        <div class="list_item">
            <div class="list_info list_drive">
                <div class="list_title_info">
                    <p class="title_name">Имя</p>
                    <p class="info_value"><?= $item['name'] ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Дата и время</p>
                    <p class="info_value"><?= date_format(date_create($item['date']), 'd.m.Y / H:i')  ?></p>
                </div>
                <div class="list_title_info mobile-position-model">
                    <p class="title_name">Марка</p>
                    <p class="info_value"><?= $item['brend'] ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Телефон</p>
                    <p class="info_value"><?= $item['phone'] ?></p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Адрес</p>
                    <p class="info_value">ул. Московская, 20</p>
                </div>
                <div class="list_title_info">
                    <p class="title_name">Модель</p>
                    <p class="info_value"><?= $item['model'] ?></p>
                </div>
            </div>
            <div class="btns">
                <?
                if ($item['status'] == 1) { ?>
                    <button class="btn red" onclick="document.location.href='?p=drive&status=<?= $_POST['dop_param'] ?><?= isset($search) ? '&search=' . $search : '' ?>&status_edit=<?= $item['id'] ?>'">Отменить</button>
                <? } elseif ($item['status'] == 2) { ?>
                    <p>Завершен</p>
                <? } else { ?>
                    <button class="btn red" onclick="document.location.href='?p=drive&status=<?= $_POST['dop_param'] ?><?= isset($search) ? '&search=' . $search : '' ?>&status_edit=<?= $item['id'] ?>&back'">Вернуть</button>
                    <!-- <p>Отменено</p> -->
                <? } ?>
            </div>
        </div>
    <? $i++;
    }
}

if ($i == 0) {
    if (empty($search)) { ?>
        <p>Здесь пока нет записей</p>
    <? } else { ?>
        <p>Ничего не найдено</p>
<? }
}
