<?
if (isset($_GET['c'])) {
    switch ($_GET['c']) {
        case 'add':
            include('administrator/add.php');
            break;

        case 'edit':
            include('administrator/edit.php');
            break;

        case 'carpage':
            include('administrator/carpage.php');
            break;

        case 'addwell':
            include('administrator/addwell.php');
            break;

        case 'adderror':
            include('administrator/adderror.php');
            break;

        default:
            include('pages/404.php');
            break;
    }
} else { ?>

    <h2 class="mobile-h2">Автомобили</h2>
    <div class="filter_list">
        <div class="filter">
            <div class="search-input">
                <input type="text" name="search" placeholder="Поиск" value="<?= $_GET['search'] ?? '' ?>" oninput="admin_search_list('cars_list', 'cars', this)">
                <img src="assets/image/admin_icon/search.svg" alt="">
            </div>
            <a href="?p=cars&c=add" class="btn">
                <p>Добавить автомобиль</p>
                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
        <div class="cars_list">
            <?
            if (isset($_GET['search'])) {
                $dop_sql = " WHERE `name` LIKE '%" . $_GET['search'] . "%'";
            } else {
                $dop_sql = "";
            }
            $dop_sql .= " ORDER BY t1.id";
            foreach ($connect->query("SELECT t1.*, t3.name AS brend, t2.model FROM `cars` t1 JOIN `model` t2 ON t1.model_id = t2.id JOIN `brend` t3 ON t2.brend_id = t3.id" . $dop_sql) as $car) { ?>
                <div class="car_item" onclick="document.location.href='?p=cars&c=carpage&id=<?= $car['id'] ?>'">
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
                            <a href="?p=cars&c=carpage&id=<?= $car['id'] ?>" class="btn">
                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            <? } ?>
        </div>
    </div>
<? } ?>