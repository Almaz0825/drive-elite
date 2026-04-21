<?
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

if (isset($_GET['status_edit'])) {
    $connect->query("UPDATE `drive` SET `status`=" . (isset($_GET['back']) ? "1" : "3") . " WHERE `id`='" . $_GET['status_edit'] . "'");
    echo '<script>document.location.href="?p=drive&status=' . $_GET['status'] . (isset($_GET['search']) ? "&search=$search" : "") . '"</script>';
}

if (!isset($_GET['status'])) {
    echo '<script>document.location.href="?p=drive&status=1"</script>';
}
?>

<h2 class="mobile-h2">Тест-драйвы</h2>
<div class="filter_list">
    <div class="filter filter_short filter-search-sort">
        <div class="search-input">
            <input type="text" name="search" placeholder="Поиск" value="<?= $_GET['search'] ?? '' ?>" oninput="admin_search_list('list', 'drive', this, <?= $_GET['status'] ?>)">
            <img src="assets/image/admin_icon/search.svg" alt="">
        </div>
        <div class="filter_sort">
            <a href="?p=drive<?= isset($_GET['search']) ? "&search=$search" : "" ?>&status=1" <?= $_GET['status'] == 1 ? 'class="active"' : '' ?>>незавершенные</a>
            <a href="?p=drive<?= isset($_GET['search']) ? "&search=$search" : "" ?>&status=2" <?= $_GET['status'] == 2 ? 'class="active"' : '' ?>>завершенные</a>
            <a href="?p=drive<?= isset($_GET['search']) ? "&search=$search" : "" ?>&status=3" <?= $_GET['status'] == 3 ? 'class="active"' : '' ?>>отмененные</a>
        </div>
    </div>
    <div class="list">
        <?
        $dop_sql = " WHERE t1.status=" . $_GET['status'];

        if (isset($_GET['search'])) {
            $dop_sql .= " AND (t1.name LIKE '%$search%' OR t1.phone LIKE '%$search%' OR t2.model LIKE '%$search%' OR t3.name LIKE '%$search%' OR t1.date LIKE '%$search%')";
        }

        $res = $connect->query("SELECT t1.*, t2.model, t3.name brend, t4.id car_id FROM `drive` t1 JOIN `model` t2 ON t1.model_id=t2.id JOIN `brend` t3 ON t2.brend_id=t3.id JOIN `cars` t4 ON t2.id=t4.model_id" . $dop_sql);
        if ($res->rowCount() == 0) { ?>
            <p>Здесь пока нет записей</p>
            <? } else {
            foreach ($res as $item) { ?>
                <div class="list_item">
                    <div class="list_info list_drive">
                        <div class="list_title_info">
                            <p class="title_name">Имя</p>
                            <p class="info_value text-nowrap" <?= strlen($item['name']) > 20 ? "title='" . $item['name'] . "'" : "" ?>><?= $item['name'] ?></p>
                        </div>
                        <div class="list_title_info">
                            <p class="title_name">Дата и время</p>
                            <p class="info_value"><?= date_format(date_create($item['date']), 'd.m.Y / H:i')  ?></p>
                        </div>
                        <div class="list_title_info mobile-position-model">
                            <p class="title_name">Марка</p>
                            <p class="info_value text-nowrap" <?= strlen($item['brend']) > 30 ? "title='" . $item['brend'] . "'" : "" ?>><?= $item['brend'] ?></p>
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
                            <p class="info_value text-nowrap max-width" <?= strlen($item['model']) > 30 ? "title='" . $item['model'] . "'" : "" ?>><?= $item['model'] ?></p>
                        </div>
                    </div>
                    <div class="btns">
                        <?
                        if ($item['status'] == 1) { ?>
                            <button class="btn red" onclick="document.location.href='?p=drive&status=<?= $_GET['status'] ?><?= isset($search) ? '&search=' . $search : '' ?>&status_edit=<?= $item['id'] ?>'">Отменить</button>
                        <? } elseif ($item['status'] == 2) { ?>
                            <p>Завершен</p>
                        <? } else { ?>
                            <button class="btn red" onclick="document.location.href='?p=drive&status=<?= $_GET['status'] ?><?= isset($search) ? '&search=' . $search : '' ?>&status_edit=<?= $item['id'] ?>&back'">Вернуть</button>
                            <!-- <p>Отменено</p> -->
                        <? } ?>
                    </div>
                </div>
        <?
            }
        }
        ?>
    </div>
</div>