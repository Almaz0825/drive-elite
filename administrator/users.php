<?
if (isset($_GET['block'])) {
    $connect->query("UPDATE `users` SET `role`='3' WHERE `id`=" . $_GET['block'] . "");
    echo "<script>document.location.href='?p=users" . ($_GET['search'] ? '&search=' . $_GET['search'] . '' : '') . "'</script>";
}

if (isset($_GET['unblock'])) {
    $connect->query("UPDATE `users` SET `role`='1' WHERE `id`=" . $_GET['unblock'] . "");
    echo "<script>document.location.href=" . ($_GET['search'] ? '&search=' . $_GET['search'] . '' : '') . "'</script>";
}
?>

<h2 class="mobile-h2">Пользователи</h2>
<div class="filter_list">
    <div class="filter filter_short">
        <div class="search-input">
            <input type="text" name="search" placeholder="Поиск" value="<?= $_GET['search'] ?? '' ?>" oninput="admin_search_list('list', 'users', this)">
            <img src="assets/image/admin_icon/search.svg" alt="">
        </div>
    </div>
    <div class="list">
        <?
        if (isset($_GET['search'])) {
            $dop_sql = " AND (`name` LIKE '%" . $_GET['search'] . "%' OR `surname` LIKE '%" . $_GET['search'] . "%' OR `email` LIKE '%" . $_GET['search'] . "%')";
        } else {
            $dop_sql = "";
        }
        foreach ($connect->query("SELECT * FROM `users` WHERE `role`!=2" . $dop_sql) as $item) {
        ?>
            <div class="list_item">
                <div class="list_info">
                    <div class="list_title_info">
                        <p class="title_name">Имя</p>
                        <p class="info_value text-nowrap" <?= strlen($item['name']) > 20 ? "title='" . $item['name'] . "'" : "" ?>><?= $item['name'] ?? "Не добавлено" ?></p>
                    </div>
                    <div class="list_title_info">
                        <p class="title_name">Фамилия</p>
                        <p class="info_value text-nowrap" <?= strlen($item['surname']) > 20 ? "title='" . $item['surname'] . "'" : "" ?>><?= $item['surname'] ?? "Не добавлено" ?></p>
                    </div>
                    <div class="list_title_info">
                        <p class="title_name">Почта</p>
                        <p class="info_value text-nowrap" <?= strlen($item['email']) > 20 ? "title='" . $item['email'] . "'" : "" ?>><?= $item['email'] ?></p>
                    </div>
                </div>
                <div class="btns">
                    <?
                    if ($item['role'] == 1) { ?>
                        <a href="<?= $_SERVER['REQUEST_URI'] ?>&block=<?= $item['id'] ?>" class="btn red">Заблокировать</a>
                    <? } elseif ($item['role'] == 3) { ?>
                        <a href="<?= $_SERVER['REQUEST_URI'] ?>&unblock=<?= $item['id'] ?>" class="btn darkblue">Разблокировать</a>
                    <? } ?>
                </div>
            </div>
        <? } ?>
    </div>
</div>