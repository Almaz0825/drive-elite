<?
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

if (isset($_GET['status_edit'])) {
    $connect->query("UPDATE `request` SET `status`='" . $_GET['status_edit'] . "' WHERE `id`=" . $_GET['id']);
    echo '<script>document.location.href="?p=request&status=' . $_GET['status'] . (isset($_GET['search']) ? "&search=$search" : "") . '"</script>';
}

if (!isset($_GET['status'])) {
    echo '<script>document.location.href="?p=request&status=1"</script>';
}
?>
<h2 class="mobile-h2">Заявки</h2>
<div class="filter_list">
    <div class="filter filter_short filter-search-sort">
        <div class="search-input">
            <input type="text" name="search" placeholder="Поиск" value="<?= $_GET['search'] ?? '' ?>" oninput="admin_search_list('list', 'request', this, <?= $_GET['status'] ?>)">
            <img src="assets/image/admin_icon/search.svg" alt="">
        </div>
        <div class="filter_sort">
            <a href="?p=request<?= isset($_GET['search']) ? "&search=$search" : "" ?>&status=1" <?= $_GET['status'] == 1 ? 'class="active"' : '' ?>>новые</a>
            <a href="?p=request<?= isset($_GET['search']) ? "&search=$search" : "" ?>&status=2" <?= $_GET['status'] == 2 ? 'class="active"' : '' ?>>принятые</a>
            <a href="?p=request<?= isset($_GET['search']) ? "&search=$search" : "" ?>&status=3" <?= $_GET['status'] == 3 ? 'class="active"' : '' ?>>отклоненные</a>
        </div>
    </div>
    <div class="list">
        <?
        $dop_sql = " WHERE t1.status=" . $_GET['status'];

        if (isset($_GET['search'])) {
            $dop_sql .= " AND (t1.name LIKE '%$search%' OR t1.phone LIKE '%$search%' OR t2.model LIKE '%$search%' OR t3.name LIKE '%$search%')";
        }

        $res = $connect->query("SELECT t1.*, t2.model, t3.name brend FROM `request` t1 JOIN `model` t2 ON t1.model_id=t2.id JOIN `brend` t3 ON t2.brend_id=t3.id" . $dop_sql);
        if ($res->rowCount() == 0) { ?>
            <p>Здесь пока нет записей</p>
            <? } else {
            foreach ($res as $item) {
            ?>
                <div class="list_item">
                    <div class="list_info list_users">
                        <div class="list_title_info">
                            <p class="title_name">Имя</p>
                            <p class="info_value text-nowrap" <?= strlen($item['name']) > 20 ? "title='" . $item['name'] . "'" : "" ?>><?= $item['name'] ?></p>
                        </div>
                        <div class="list_title_info">
                            <p class="title_name">Телефон</p>
                            <p class="info_value text-nowrap"><?= $item['phone'] ?></p>
                        </div>
                        <div class="list_title_info">
                            <p class="title_name">Марка</p>
                            <p class="info_value text-nowrap" <?= strlen($item['brend']) > 20 ? "title='" . $item['brend'] . "'" : "" ?>><?= $item['brend'] ?></p>
                        </div>
                        <div class="list_title_info">
                            <p class="title_name">Модель</p>
                            <p class="info_value text-nowrap max-width" <?= strlen($item['model']) > 30 ? "title='" . $item['model'] . "'" : "" ?>><?= $item['model'] ?></p>
                        </div>
                    </div>
                    <div class="btns">
                        <?
                        if ($item['status'] == 2) { ?>
                            <button onclick="document.location.href='?p=request&status=<?= $_GET['status'] ?>&id=<?= $item['id'] ?>&status_edit=3'" class="btn red">Отклонить</button>
                        <? } elseif ($item['status'] == 3) { ?>
                            <button onclick="document.location.href='?p=request&status=<?= $_GET['status'] ?>&id=<?= $item['id'] ?>&status_edit=2'" class="btn darkblue">Принять</button>
                        <? } else { ?>
                            <button onclick="document.location.href='?p=request&status=<?= $_GET['status'] ?>&id=<?= $item['id'] ?>&status_edit=2'" class="btn darkblue">Принять</button>
                            <button onclick="document.location.href='?p=request&status=<?= $_GET['status'] ?>&id=<?= $item['id'] ?>&status_edit=3'" class="btn red">Отклонить</button>
                        <? } ?>
                    </div>
                </div>
        <?
            }
        } ?>
    </div>
</div>