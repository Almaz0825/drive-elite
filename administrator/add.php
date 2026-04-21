<?
if (isset($_POST['add'])) {
    $brend = trim($_POST['brend']);
    $model = trim($_POST['model']);
    $date = $_POST['date'];
    $body = $_POST['body'];
    $color = trim($_POST['color']);
    $color = mb_strtoupper(mb_substr($color, 0, 1)) . mb_substr($color, 1);
    $power = $_POST['power'];
    $volume = $_POST['volume'];
    $fuel = $_POST['fuel'];
    $price = mb_ereg_replace('[\s]', '', $_POST['price']);

    $flag = true;

    $error = '<p class="error error_abs">Введите данные</p>';
}
?>

<div class="title_list">
    <h2>Добавление автомобиля</h2>
    <form method="post" name="add" enctype="multipart/form-data" class="form-add-edit">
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
                <ul class="content custom-scrollbar"></ul>
            </div>
            <div class="file-input">
                <input type="file" name="image[]" id="file_img_add" multiple required>
                <label for="file_img_add" class="btn">Добавить файлы</label>
            </div>
            <?
            if (isset($_POST['add'])) {
                if (count($_FILES['image']) > 20) {
                    $flag = false;
                    echo '<p class="error error_abs">Не больше 20 файлов</p>';
                }
            }
            ?>
        </div>
        <div class="inputs">
            <div class="input-label-gray">
                <label for="brend">Марка</label>
                <input type="text" name="brend" id="brend" required list="brend-list" value="<?= $brend ?? '' ?>" autocomplete="off" maxlength="100">
                <datalist id="brend-list">
                    <?
                    foreach ($connect->query("SELECT * FROM `brend`") as $item) {
                    ?>
                        <option value="<?= $item['name'] ?>"></option>
                    <?
                    }
                    ?>
                </datalist>
                <?
                if (isset($_POST['add'])) {
                    if (empty($brend)) {
                        $flag = false;
                        echo $error;
                    }
                }
                ?>
            </div>
            <div class="input-label-gray">
                <label for="model">Модель</label>
                <input type="text" name="model" id="model" required value="<?= $model ?? '' ?>" maxlength="100">
                <?
                if (isset($_POST['add'])) {
                    if (empty($model)) {
                        $flag = false;
                        echo $error;
                    }
                }
                ?>
            </div>
            <div class="input-label-gray">
                <label for="date">Год выпуска</label>
                <input type="number" name="date" id="date" min="1900" max="<?= date('Y') ?>" maxlength="4" required value="<?= $date ?? '' ?>">
            </div>
            <div class="input-label-gray">
                <label for="body">Тип кузова</label>
                <div class="select_container">
                    <select name="body" id="body" required>
                        <option value="">-- Выбрать тип кузова --</option>
                        <?
                        foreach ($connect->query("SELECT * FROM `body`") as $item) { ?>
                            <option value="<?= $item['id'] ?>" <?= (isset($body) && $body == $item['id']) ? "selected" : "" ?>><?= $item['name'] ?></option>
                        <? } ?>
                    </select>
                </div>
            </div>
            <div class="input-label-gray">
                <label for="color">Цвет</label>
                <input type="text" name="color" id="color" required value="<?= $color ?? '' ?>" maxlength="50">
                <?
                if (isset($_POST['add'])) {
                    if (empty($color)) {
                        $flag = false;
                        echo $error;
                    }
                }
                ?>
            </div>
            <div class="input-label-gray">
                <label for="power">Мощность, л.с.</label>
                <input type="number" name="power" id="power" min="0" max="10000" required value="<?= $power ?? '' ?>">
            </div>
            <div class="input-label-gray">
                <label for="volume">Объем, л.</label>
                <input type="number" name="volume" id="volume" min="0" step="0.1" max="10" required value="<?= $volume ?? '' ?>">
            </div>
            <div class="input-label-gray">
                <label for="fuel">Тип топлива</label>
                <div class="select_container">
                    <select name="fuel" id="fuel" required>
                        <option value="">-- Выбрать тип топлива --</option>
                        <?
                        foreach ($connect->query("SELECT * FROM `fuel`") as $item) { ?>
                            <option value="<?= $item['id'] ?>" <?= (isset($fuel) && $fuel == $item['id']) ? "selected" : "" ?>><?= $item['name'] ?></option>
                        <? } ?>
                    </select>
                </div>
            </div>
            <div class="input-label-gray">
                <label for="price">Цена, ₽</label>
                <input class="input-number" type="text" name="price" id="price" min="0" required value="<?= $price ?? '' ?>">
            </div>
            <div class="btns">
                <input type="submit" name="add" value="Добавить" class="btn-add">
                <input type="reset" value="Сбросить" class="btn-reset" onclick="document.querySelector('.image_container .content').innerHTML=''">
            </div>
        </div>
    </form>
</div>

<?
if (isset($_POST['add'])) {
    if (!$flag) {
        return;
    }
    $id = $connect->query("SELECT `id` FROM `cars` ORDER BY `cars`.`id` DESC LIMIT 1")->fetch()['id'];
    $id++;

    $img_path = "assets/image/catalog/id_" . $id . "/";

    $brend_id = $connect->query("SELECT * FROM `brend` WHERE `name`='$brend'");
    if ($brend_id->rowCount() > 0) {
        $brend_id = $brend_id->fetch()['id'];
    } else {
        $connect->query("INSERT INTO `brend`(`name`) VALUES('$brend')");
        $brend_id = $connect->query("SELECT * FROM `brend` ORDER BY `id` DESC")->fetch()['id'];
    }

    $model_id = $connect->query("SELECT * FROM `model` WHERE `brend_id`='$brend_id' AND `model`='$model'");
    if ($model_id->rowCount() > 0) {
        $model_id = $model_id->fetch()['id'];
    } else {
        $connect->query("INSERT INTO `model`(`brend_id`, `model`) VALUES('$brend_id', '$model')");
        $model_id = $connect->query("SELECT * FROM `model` ORDER BY `id` DESC")->fetch()['id'];
    }

    $exist_test = $connect->query("SELECT * FROM `cars` WHERE
    `model_id`='$model_id' AND
    `body_id`='$body' AND
    `date`='$date' AND
    `color`='$color' AND
    `power`='$power' AND
    `volume`='$volume' AND
    `fuel_id`='$fuel' AND
    `price`='$price' LIMIT 1");
    if ($exist_test->rowCount() > 0) {
?>
        <script>
            setTimeout(() => {
                alert("Такой автомобиль уже есть");
            }, 100);
        </script>
<? return;
    }

    $connect->query("INSERT INTO `cars`(
        `id`,
        `model_id`,
        `body_id`,
        `date`,
        `color`,
        `power`,
        `volume`,
        `fuel_id`,
        `price`,
        `image`
        )
        VALUES(
        '$id',
        '$model_id',
        '$body',
        '$date',
        '$color',
        '$power',
        '$volume',
        '$fuel',
        '$price',
        '$img_path'
        )");

    if ($connect->query("SELECT * FROM `cars` WHERE `id`='$id'")->rowCount() > 0) {

        if (is_uploaded_file($_FILES['image']['tmp_name'][0])) {
            mkdir($img_path, 0777, true);
            $i = 1;
            foreach ($_FILES['image']['tmp_name'] as $item) {
                if ($i < 10) {
                    move_uploaded_file($item, $img_path . "image_0" . $i . ".png");
                } else {
                    move_uploaded_file($item, $img_path . "image_" . $i . ".png");
                }
                $i++;
            }
        }

        echo '<script>document.location.href="?p=cars&c=addwell"</script>';
    } else {
        echo '<script>document.location.href="?p=cars&c=adderror"</script>';
    }
}
?>