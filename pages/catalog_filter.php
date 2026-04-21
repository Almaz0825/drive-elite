<?
try {
    $connect = new PDO("mysql:host=localhost;dbname=drive_elite", 'root', '');
} catch (PDOException $e) {
    die($e);
}

$filter = $_POST['filter'] ?? $_GET;

switch ($filter['sort']) {
    case '1':
        $sort_sql = " ORDER BY t1.id ASC";
        break;

    case '2':
        $sort_sql = " ORDER BY t1.price ASC";
        break;

    case '3':
        $sort_sql = " ORDER BY t1.price DESC";
        break;

    case '4':
        $sort_sql = " ORDER BY brend ASC";
        break;

    default:
        $sort_sql = " ORDER BY t1.id ASC";
        break;
}

if ($filter['search']) {
    $dop_sql = " WHERE (t2.model LIKE '%" . $filter['search'] . "%' OR t3.name LIKE '%" . $filter['search'] . "%')";
} else {
    $dop_sql = " WHERE 1";
}

if ($filter['c']) {
    $dop_sql .= " AND t3.id='" . $filter['c'] . "'";
}

if ($filter['c2']) {
    if (isset($_GET['c2'])) {
        $filter['c2'] = explode(",", $filter['c2']);
    }
    $dop_sql .= " AND t1.model_id IN(" . $filter['c2'][0] . "";
    for ($i = 1; $i < count($filter['c2']); $i++) {
        $dop_sql .= "," . $filter['c2'][$i];
    }
    $dop_sql .= ")";
}

if ($filter['c3']) {
    if (isset($_GET['c3'])) {
        $filter['c3'] = explode(",", $filter['c3']);
    }
    $dop_sql .= " AND t1.body_id IN(" . $filter['c3'][0] . "";
    for ($i = 1; $i < count($filter['c3']); $i++) {
        $dop_sql .= "," . $filter['c3'][$i];
    }
    $dop_sql .= ")";
}

if ($filter['price-min'] && $filter['price-min'] >= 0) {
    $dop_sql .= " AND t1.price>='" . $filter['price-min'] . "'";
}

if ($filter['price-max'] && $filter['price-max'] >= 0) {
    $dop_sql .= " AND t1.price<='" . $filter['price-max'] . "'";
}

if ($filter['power-min'] && $filter['power-min'] >= 0) {
    $dop_sql .= " AND t1.power>='" . $filter['power-min'] . "'";
}

if ($filter['power-max'] && $filter['power-max'] >= 0) {
    $dop_sql .= " AND t1.power<='" . $filter['power-max'] . "'";
}

if ($filter['volume-min'] && $filter['volume-min'] >= 0) {
    $dop_sql .= " AND t1.volume>='" . $filter['volume-min'] . "'";
}

if ($filter['volume-max'] && $filter['volume-max'] >= 0) {
    $dop_sql .= " AND t1.volume<='" . $filter['volume-max'] . "'";
}

$i = 0;
foreach ($connect->query("SELECT t1.*, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id" . $dop_sql . $sort_sql) as $car) {
    $i++; ?>

    <div class="car_item" onclick="document.location.href='?page=carpage&id=<?= $car['id'] ?>'">
        <?
        if (isset($_POST['filter'])) { ?>
            <img src="<?= $car['image'] . scandir('../' . $car['image'])[2] ?>" alt="">
        <? } else { ?>
            <img src="<?= $car['image'] . scandir($car['image'])[2] ?>" alt="">
        <? } ?>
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
        if (isset($_SESSION['user']) || $filter['user_id']) {
            $user_id = $user['id'] ?? $filter['user_id'];
            if ($connect->query("SELECT * FROM `favorite` WHERE `product_id`=" . $car['id'] . " AND `user_id`=$user_id")->rowCount() > 0) {
                $fav = true;
            } else {
                $fav = false;
            } ?>
            <svg class="fav_btn <?= $fav ? "active" : "" ?>" onclick="fav_btn(this, <?= $car['id'] ?>); event.stopPropagation();" width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13.9421 12.4285C12.5607 13.7387 11.0751 14.9332 9.5 16C7.92493 14.9332 6.43928 13.7387 5.0579 12.4285C3.99285 11.4086 2.96435 10.264 2.20615 9.08428C1.442 7.89693 1 6.74459 1 5.69476C1 2.55296 3.1658 1 5.2704 1C6.6236 1 7.91305 1.63212 8.84295 2.76908L9.5 3.57204L10.1562 2.76908C11.0827 1.63554 12.3747 1 13.7296 1C15.8342 1.00085 18 2.55382 18 5.69561C18 6.74459 17.558 7.89607 16.7938 9.08428C16.0357 10.2631 15.0072 11.4095 13.9421 12.4285Z" stroke-width="2" />
            </svg>
        <? } ?>
    </div>
<? }

if ($i == 0) { ?>
    <div class="catalog_empty">
        <img src="assets/image/catalog/empty.png" alt="">
        <p>По вашему запросу ничего не найдено</p>
    </div>
<? } ?>