<?
if (isset($_POST['id'])) {
    try {
        $connect = new PDO("mysql:host=localhost;dbname=drive_elite", 'root', '');
    } catch (PDOException $e) {
        die($e);
    }
}

if ($_POST['home_page']) {
    if ($_POST['bool'] == 1) { ?>
        <option value="" selected>Модель</option>
    <? } else { ?>
        <option value="" selected>Все модели</option>
    <? }
    foreach (($connect->query("SELECT * FROM model WHERE `brend_id`=" . $_POST['id'])) as $item) { ?>
        <option value="<?= $item['id'] ?>"><?= $item['model'] ?></option>
    <? } ?>
    <? } else {
    $result = $connect->query("SELECT * FROM `model` WHERE `brend_id`=" . ($_POST['id'] ?? $_GET['c']) . "");
    if ($result) {
        $count = $result->rowCount();
    ?>
        <div class="content <?= $count >= 5 ? "content_fix" : "" ?> custom-scrollbar">
            <?
            $i = 1;
            if (isset($_GET['c2'])) {
                $c2 = explode(",", $_GET['c2']);
            }

            foreach ($result as $item) { ?>
                <div class="checkbox_item" title="<?= $item['model'] ?>">
                    <input type="checkbox" name="c2" id="c-2-<?= $i ?>" class="checkbox" value="<?= $item['id'] ?>" <?= ($_GET['c2'] && in_array($item['id'], $c2)) ? "checked" : "" ?>>
                    <label for="c-2-<?= $i ?>">
                        <span class="custom_checbox">
                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="17" height="17" rx="3" fill="#A2001D"></rect>
                                <path d="M4.5 8.49989L7.16686 11.1667L12.5 5.83301" stroke="white" stroke-width="1.25717" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                        <div class="text-nowrap">
                            <?= $item['model'] ?>
                        </div>
                    </label>
                </div>
            <? $i++;
            } ?>
        </div>
        <?
        if ($count >= 5) {
        ?>
            <button type="button" class="all_btn" onclick="specs_all_btn(this)">
                <span class="all_btn_p">Показать все</span>
                <svg width="5" height="10" viewBox="0 0 5 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 3L4 6L1 9" stroke="#A2001D" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
<?
        }
    }
} ?>