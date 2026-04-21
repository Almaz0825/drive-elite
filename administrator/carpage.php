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

if (isset($_GET['del'])) {
    function remove_dir($dir)
    {
        if ($objs = glob($dir . '/*')) {
            foreach ($objs as $obj) {
                is_dir($obj) ? remove_dir($obj) : unlink($obj);
            }
        }
        rmdir($dir);
    }

    if ($connect->query("SELECT * FROM `cars` WHERE `model_id`='" . $car['model_id'] . "'")->rowCount() <= 1) {
        $connect->query("DELETE FROM `model` WHERE `id`='" . $car['model_id'] . "'");
    }
    if ($connect->query("SELECT * FROM `model` WHERE `brend_id`='" . $car['brend_id'] . "'")->rowCount() == 0) {
        $connect->query("DELETE FROM `brend` WHERE `id`='" . $car['brend_id'] . "'");
    }
    $connect->query("DELETE FROM `cars` WHERE `id`='" . $car['id'] . "'");

    remove_dir($car['image']);
    echo '<script>document.location.href="?p=cars"</script>';
}
?>

<div class="modal_container" id="modal-del-2">
    <div class="modal">
        <p class="title">Удалить данный автомобиль?</p>
        <div class="btns">
            <a href="?p=cars&c=carpage&id=<?= $car['id'] ?>&del" class="btn red">Удалить</a>
            <button class="btn darkblue close_btn">Отменить</button>
        </div>
    </div>
</div>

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
        <div class="car_name">
            <p class="brend"><?= $car['brend'] ?></p>
            <p class="model"><?= $car['model'] ?></p>
        </div>
        <div class="price-btn">
            <div class="price_block">
                <p class="title">Цена</p>
                <p class="price"><?= number_format($car['price'], 0, '.', ' ') ?> ₽</p>
            </div>
            <div class="btns">
                <a href="?p=cars&c=edit&id=<?= $car['id'] ?>" class="btn darkblue">Редактировать</a>
                <button class="btn red" onclick="Modal_open('modal-del-2')">Удалить</button>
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