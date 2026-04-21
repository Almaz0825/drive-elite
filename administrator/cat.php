<?
if (isset($_POST['cat_add'])) {
    $connect->query("INSERT INTO `body` (`name`) VALUES ('" . $_POST['cat'] . "')");
    echo '<script>document.location.href="?p=cat"</script>';
}

if (isset($_POST['cat_edit'])) {
    $connect->query("UPDATE `body` SET `name`='" . $_POST['cat'] . "' WHERE `id`=" . $_POST['cat_id'] . "");
    echo '<script>document.location.href="?p=cat"</script>';
}

if (isset($_POST['cat_del'])) {
    $connect->query("DELETE FROM `body` WHERE `id`=" . $_POST['cat_id'] . "");
    echo '<script>document.location.href="?p=cat"</script>';
}
?>

<div class="modal_container" id="modal-add">
    <form method="post" class="modal">
        <p class="title">Добавление</p>
        <div class="input-label-gray">
            <input type="text" name="cat" id="cat" required maxlength="50">
            <p class="error" style="display: none;">Такая категория уже есть</p>
        </div>
        <div class="btns">
            <input type="submit" name="cat_add" class="btn red" value="Добавить">
            <button type="reset" class="btn darkblue close_btn">Отменить</button>
        </div>
    </form>
</div>

<div class="modal_container" id="modal-edit">
    <form method="post" class="modal">
        <p class="title">Редактирование</p>
        <div class="input-label-gray">
            <input type="text" name="cat" id="cat" required maxlength="50">
            <input type="hidden" name="cat_id" id="cat_id">
            <p class="error" style="display: none;">Такая категория уже есть</p>
        </div>
        <div class="btns">
            <input type="submit" name="cat_edit" class="btn red" value="Сохранить">
            <button type="button" class="btn darkblue close_btn">Отменить</button>
        </div>
    </form>
</div>

<div class="modal_container" id="modal-del">
    <form method="post" class="modal">
        <p class="title">Удалить категорию “<span class="cat_del_name"></span>”?</p>
        <p class="error" style="display: none;">Данная категория используется: <span id="cat_count"></span></p>
        <input type="hidden" name="cat_id" id="cat_id">
        <div class="btns">
            <input type="submit" name="cat_del" class="btn red" value="Удалить">
            <button type="button" class="btn darkblue close_btn">Отменить</button>
        </div>
    </form>
</div>

<h2 class="mobile-h2">Категории</h2>
<div class="filter_list">
    <div class="filter filter_short">
        <div class="search-input">
            <input type="text" name="search" placeholder="Поиск" value="<?= $_GET['search'] ?? '' ?>" oninput="admin_search_list('list', 'cat', this)">
            <img src="assets/image/admin_icon/search.svg" alt="">
        </div>
        <button class="btn" onclick="Modal_open('modal-add'); Modal_form('modal-add')">
            <p>Добавить категорию</p>
            <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.93994 13.7802L10.2866 9.43355C10.7999 8.92021 10.7999 8.08021 10.2866 7.56688L5.93994 3.22021" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </div>
    <div class="list">
        <?
        if (isset($_GET['search'])) {
            $dop_sql = " WHERE `name` LIKE '%" . $_GET['search'] . "%'";
        } else {
            $dop_sql = "";
        }
        foreach ($connect->query("SELECT * FROM `body`" . $dop_sql) as $item) { ?>
            <div class="list_item">
                <p class="name text-nowrap" <?= strlen($item['name']) > 30 ? "title='" . $item['name'] . "'" : "" ?>><?= $item['name'] ?></p>
                <div class="btns">
                    <button class="btn darkblue" onclick="Modal_open('modal-edit', 1, <?= $item['id'] ?>, this); Modal_form('modal-edit')">Редактировать</button>
                    <?
                    $count = $connect->query("SELECT COUNT(*) c FROM `cars` WHERE `body_id`=" . $item['id'])->fetch()['c'];
                    ?>
                    <button class="btn red" onclick="Modal_open('modal-del', 2, <?= htmlspecialchars($item['id']) ?>, this); <?= $count ? 'category_delete(' . $count . ')' : '' ?>">Удалить</button>
                </div>
            </div>
        <? } ?>
    </div>
</div>