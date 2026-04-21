<?
try {
    $connect = new PDO("mysql:host=localhost;dbname=drive_elite", 'root', '');
} catch (PDOException $e) {
    die($e);
}

foreach ($connect->query("SELECT t1.*, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id WHERE t1.body_id='" . $_POST['id'] . "' LIMIT 3") as $car) { ?>
    <div class="card">
        <img src="<?= $car['image'] . scandir('../' . $car['image'])[2] ?>" alt="">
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

<a href="?page=catalog&c3=<?= $_POST['id'] ?>" class="btn catalog_btn">
    <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
</a>