<?
if (isset($_GET['id'])) {
    if (empty($_GET['id'])) {
        include('pages/404.php');
        return;
    }

    $car = $connect->query("SELECT t1.*, t3.id AS brend_id, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id WHERE t1.id=" . $_GET['id'] . "")->fetch();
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

if (isset($_POST['edit'])) {
    $brend = trim($_POST['brend']);
    $model = trim($_POST['model']);
    $date = $_POST['date'];
    $body = $_POST['body'];
    $color = trim($_POST['color']);
    $power = $_POST['power'];
    $volume = $_POST['volume'];
    $fuel = $_POST['fuel'];
    $price = mb_ereg_replace('[\s]', '', $_POST['price']);

    $flag = true;

    $error = [
        'brend' => '',
        'model' => '',
        'color' => ''
    ];

    if (empty($brend)) {
        $flag = false;
        $error['brend'] = 'Введите данные';
    }

    if (empty($model)) {
        $flag = false;
        $error['model'] = 'Введите данные';
    }

    if (empty($color)) {
        $flag = false;
        $error['color'] = 'Введите данные';
    }
}

if (!isset($_POST['edit']) || $flag === false) { ?>
    <div class="title_list">
        <h2>Редактирование автомобиля</h2>
        <form method="post" enctype="multipart/form-data" class="form-add-edit" autocomplete="off">
            <div class="image_add">
                <div class="image_container">
                    <svg class="fon fon1" width="425" height="446" viewBox="0 0 425 446" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="0.5" y="0.5" width="424" height="445" rx="4.5" stroke="#72767C" stroke-dasharray="10 10" />
                    </svg>
                    <svg class="fon fon2" width="630" height="240" viewBox="0 0 630 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="0.5" y="0.5" width="628" height="239" rx="4.5" stroke="#72767C" stroke-dasharray="10 10" />
                    </svg>
                    <svg class="fon fon3" width="350" height="300" viewBox="0 0 350 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="0.5" y="0.5" width="349" height="299" rx="4.5" stroke="#72767C" stroke-dasharray="10 10" />
                    </svg>
                    <ul class="content custom-scrollbar">
                        <?
                        $img_list = array_splice(scandir($car['image']), 2);

                        for ($i = 0; $i < count($img_list); $i++) { ?>
                            <li class="img_item" data-id="<?= $i ?>">
                                <img src="<?= $car['image'] . $img_list[$i] ?>" alt="">
                                <svg data-imgid="<?= $i ?>" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" onclick="removeFilesItem(this)">
                                    <path d="M8.33333 8.33333L11.9999 11.9999M11.9999 11.9999L15.6665 15.6665M11.9999 11.9999L8.33333 15.6665M11.9999 11.9999L15.6665 8.33333M12 23C5.92487 23 1 18.0751 1 12C1 5.92487 5.92487 1 12 1C18.0751 1 23 5.92487 23 12C23 18.0751 18.0751 23 12 23Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </li>
                        <? } ?>
                    </ul>
                    <div class="checkbox_delete" style="display: none;">
                        <? for ($i = 0; $i < count($img_list); $i++) { ?>
                            <input type="checkbox" name="image_del[]" value="<?= $car['image'] . $img_list[$i] ?>">
                        <? } ?>
                    </div>
                </div>
                <div class="btns">
                    <div class="file-input">
                        <input type="file" name="image[]" id="file_img_add" multiple accept="image/*">
                        <label for="file_img_add" class="btn">Изменить файлы</label>
                    </div>
                    <div class="file-input">
                        <input type="file" name="image_add[]" id="file_img_add_2" multiple accept="image/*">
                        <label for="file_img_add_2" class="btn">Добавить файлы</label>
                    </div>
                </div>
                <?
                if (isset($_POST['edit'])) {
                    if (count($_FILES['image']) > 20 || (count(scandir($car['image'])) + count($_FILES['image_add']) - 2 > 20)) {
                        $flag = false;
                        echo '<p class="error error_abs">Не больше 20 файлов</p>';
                    }
                }
                ?>
            </div>
            <div class="inputs">
                <div class="input-label-gray">
                    <label for="brend">Марка</label>
                    <input type="text" name="brend" id="brend" required list="brend-list" value="<?= $brend ?? $car['brend'] ?>" autocomplete="off" maxlength="100">
                    <datalist id="brend-list">
                        <?
                        foreach ($connect->query("SELECT * FROM `brend`") as $item) {
                        ?>
                            <option value="<?= $item['name'] ?>"></option>
                        <?
                        }
                        ?>
                    </datalist>
                    <p class="error error_abs"><?= $error['brend'] ?></p>
                </div>
                <div class="input-label-gray">
                    <label for="model">Модель</label>
                    <input type="text" name="model" id="model" required value="<?= $model ?? $car['model'] ?>" maxlength="100">
                    <p class="error error_abs"><?= $error['model'] ?></p>
                </div>
                <div class="input-label-gray">
                    <label for="date">Год выпуска</label>
                    <input type="number" name="date" id="date" min="0" max="<?= date('Y') ?>" maxlength="4" required value="<?= $date ?? $car['date'] ?>">
                </div>
                <div class="input-label-gray">
                    <label for="body">Тип кузова</label>
                    <div class="select_container">
                        <select name="body" id="body" required>
                            <?
                            foreach ($connect->query("SELECT * FROM `body`") as $item) {
                                if (isset($body) && $body == $item['id']) {
                                    $bool = true;
                                } elseif (isset($body) && !$bool && $body_id == $item['id']) {
                                    $bool = true;
                                } else {
                                    $bool = false;
                                }
                            ?>
                                <option value="<?= $item['id'] ?>" <?= $bool ? "selected" : "" ?>><?= $item['name'] ?></option>
                            <? } ?>
                        </select>
                    </div>
                </div>
                <div class="input-label-gray">
                    <label for="color">Цвет</label>
                    <input type="text" name="color" id="color" required value="<?= $color ?? $car['color'] ?>" maxlength="50">
                    <p class="error error_abs"><?= $error['color'] ?></p>
                </div>
                <div class="input-label-gray">
                    <label for="power">Мощность, л.с.</label>
                    <input type="number" name="power" id="power" min="0" max="10000" required value="<?= $power ?? $car['power'] ?>">
                </div>
                <div class="input-label-gray">
                    <label for="volume">Объем, л.</label>
                    <input type="number" name="volume" id="volume" min="0" step="0.1" max="10" required value="<?= $volume ?? $car['volume'] ?>">
                </div>
                <div class="input-label-gray">
                    <label for="fuel">Тип топлива</label>
                    <div class="select_container">
                        <select name="fuel" id="fuel" required>
                            <?
                            foreach ($connect->query("SELECT * FROM `fuel`") as $item) {
                                if (isset($fuel) && $fuel == $item['id']) {
                                    $bool = true;
                                } elseif (isset($fuel) && !$bool && $fuel_id == $item['id']) {
                                    $bool = true;
                                } else {
                                    $bool = false;
                                }
                            ?>
                                <option value="<?= $item['id'] ?>" <?= $bool ? "selected" : "" ?>><?= $item['name'] ?></option>
                            <? } ?>
                        </select>
                    </div>
                </div>
                <div class="input-label-gray">
                    <label for="price">Цена, ₽</label>
                    <input class="input-number" type="text" name="price" id="price" min="0" required value="<?= number_format($price ?? $car['price'], 0, '.', ' ') ?>">
                </div>
                <input type="hidden" name="img_id">
                <div class="btns">
                    <input type="submit" name="edit" value="Сохранить" class="btn-add">
                    <?
                    if (isset($_POST['edit'])) { ?>
                        <input type="reset" value="Сбросить" class="btn-reset" onclick="document.location.href= document.location.search">
                    <? } else { ?>
                        <input type="reset" value="Сбросить" class="btn-reset">
                    <? } ?>
                </div>
            </div>
        </form>
    </div>
<? }


if (isset($_POST['edit'])) {
    if (!$flag) {
        return;
    }

    if (strtolower($car['brend']) != strtolower($brend)) {
        $brend_id = $connect->query("SELECT * FROM `brend` WHERE `name`='$brend'");
        if ($brend_id->rowCount() > 0) {
            $brend_id = $brend_id->fetch()['id'];
        } else {
            $connect->query("INSERT INTO `brend`(`name`) VALUES('$brend')");
            $brend_id = $connect->query("SELECT * FROM `brend` ORDER BY `id` DESC")->fetch()['id'];
        }

        $connect->query("UPDATE `model` SET `brend_id`='$brend_id' WHERE `id`='" . $car['model_id'] . "'");

        if ($connect->query("SELECT * FROM `model` WHERE `brend_id`='" . $car['brend_id'] . "'")->rowCount() == 0) {
            $connect->query("DELETE FROM `brend` WHERE `id`='" . $car['brend_id'] . "'");
        }
    } elseif (strtolower($car['model']) != strtolower($model)) {
        $connect->query("UPDATE `model` SET `model`='$model' WHERE `id`='" . $car['model_id'] . "'");
    }
    $model_id = $car['model_id'];

    $connect->query("UPDATE `cars`
    SET
    `model_id` = '$model_id',
    `body_id` = '$body',
    `date` = '$date',
    `color` = '$color',
    `power` = '$power',
    `volume` = '$volume',
    `fuel_id` = '$fuel',
    `price` = '$price'
    WHERE
    `id`='" . $car['id'] . "'");

    $img_arr = array_slice(scandir($car['image']), 2);

    if (strpos($img_arr[0], 'a.png') !== false) {
        $target_name_key = "a.png";
    } else {
        $target_name_key = ".png";
    }

    if (isset($_POST['image_del'])) {
        foreach ($_POST['image_del'] as $item) {
            unlink($item);
        }

        for ($i = 0; $i < count($img_arr); $i++) {
            if ($i + 1 < 10) {
                if ($img_arr[$i] != "image_0" . ($i + 1) . $target_name_key) {
                    rename($car['image'] . $img_arr[$i], $car['image'] . "image_0" . ($i + 1) . $target_name_key);
                }
            } elseif ($img_arr[$i] != "image_" . ($i + 1) . $target_name_key) {
                rename($car['image'] . $img_arr[$i], $car['image'] . "image_" . ($i + 1) . $target_name_key);
            }
        }
    }

    if (is_uploaded_file($_FILES['image']['tmp_name'][0])) {
        for ($i = 0; $i < count($img_arr); $i++) {
            unlink($car['image'] . $img_arr[$i]);
        }

        $i = 1;
        foreach ($_FILES['image']['tmp_name'] as $item) {
            if ($i < 10) {
                move_uploaded_file($item, $car['image'] . "image_0" . $i . $target_name_key);
            } else {
                move_uploaded_file($item, $car['image'] . "image_" . $i . $target_name_key);
            }
            $i++;
        }
    }

    if (is_uploaded_file($_FILES['image_add']['tmp_name'][0])) {
        $i = count(array_slice(scandir($car['image']), 2)) + 1;
        foreach ($_FILES['image_add']['tmp_name'] as $item) {
            if ($i < 10) {
                move_uploaded_file($item, $car['image'] . "image_0" . $i . $target_name_key);
            } else {
                move_uploaded_file($item, $car['image'] . "image_" . $i . $target_name_key);
            }
            $i++;
        }
    }

    if (isset($_POST['img_id']) && !empty($_POST['img_id'])) {
        $files = explode(',', $_POST['img_id']);

        $directory = $car['image'];
        $tempDir = $directory . 'temp_' . time() . '/';
        mkdir($tempDir);

        foreach ($files as $index => $file_i) {
            $oldPath = $directory . ($file_i + 1 < 10 ? "image_0" : "image_") . ($file_i + 1) . $target_name_key;
            $newPath = $tempDir . ($index + 1 < 10 ? "image_0" : "image_") . ($index + 1) . $target_name_key;

            rename($oldPath, $newPath);
        }

        $newFiles = scandir($tempDir);
        foreach ($newFiles as $file) {
            if ($file !== '.' && $file !== '..') {
                rename($tempDir . $file, $directory . $file);
            }
        }

        rmdir($tempDir);
    }

    if (
        is_uploaded_file($_FILES['image']['tmp_name'][0]) ||
        is_uploaded_file($_FILES['image_add']['tmp_name'][0]) ||
        isset($_POST['image_del']) || !empty($_POST['img_id'])
    ) {
        if ($img_arr[0] == "image_01.png") {
            for ($i = 0; $i < count($img_arr); $i++) {
                $newPath = explode('.png', $img_arr[$i])[0] . 'a.png';
                rename($car['image'] . $img_arr[$i], $car['image'] . $newPath);
            }
        } else {
            for ($i = 0; $i < count($img_arr); $i++) {
                $newPath = explode('a.png', $img_arr[$i])[0] . '.png';
                rename($car['image'] . $img_arr[$i], $car['image'] . $newPath);
            }
        }
    }

    echo '<script>document.location.href="?p=cars&c=carpage&id=' . $car['id'] . '"</script>';
}
?>