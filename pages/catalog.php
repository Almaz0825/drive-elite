<div class="road_content container mt-80">
    <div class="road_stroke">
        <a href="?page=home" class="nav-gray">Главная</a>
        <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="6.4453" y1="0.852389" x2="0.445304" y2="12.6024" stroke="black" stroke-opacity="0.5" />
        </svg>
        <a href="?page=catalog" id="road_noactive" class="<?= isset($_GET['c']) ? "nav-gray" : "nav-active" ?>">Каталог</a>
        <div class="road_stroke brend_active" <?= isset($_GET['c']) ? '' : 'style="display: none;"' ?>>
            <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="6.4453" y1="0.852389" x2="0.445304" y2="12.6024" stroke="black" stroke-opacity="0.5" />
            </svg>
            <p id="road_brend" class="nav-active"><?= isset($_GET['c']) ? $connect->query("SELECT * FROM `brend` WHERE `id`=" . $_GET['c'] . "")->fetch()['name'] : '' ?></p>
        </div>
    </div>
    <div class="content">
        <div class="filter_list">
            <div class="filter">
                <div class="select_container">
                    <select form="filter_modal" name="sort" id="sort" class="sort" onclick="Select_open(this)">
                        <option value="1" <?= ($_GET['sort'] && $_GET['sort'] == 1) ? "selected" : "" ?>>По популярности</option>
                        <option value="2" <?= ($_GET['sort'] && $_GET['sort'] == 2) ? "selected" : "" ?>>По возрастанию цены</option>
                        <option value="3" <?= ($_GET['sort'] && $_GET['sort'] == 3) ? "selected" : "" ?>>По убыванию цены</option>
                        <option value="4" <?= ($_GET['sort'] && $_GET['sort'] == 4) ? "selected" : "" ?>>По названию</option>
                    </select>
                </div>
                <div class="search-input">
                    <input type="text" name="search" placeholder="Поиск" form="filter_modal" value="<?= $_GET['search'] ?? '' ?>" autocomplete="off">
                    <img src="assets/image/admin_icon/search.svg" alt="">
                </div>
            </div>
            <div class="cars_content">
                <div class="cars_list">
                    <?
                    include('pages/catalog_filter.php');
                    ?>
                </div>
                <div class="filter_fon"></div>
                <form method="post" class="filter_block" id="filter_modal">
                    <h3>Фильтры</h3>
                    <details class="filter_item" open>
                        <summary>
                            <p>Марка</p>
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.45508 9.96004L7.71508 6.70004C8.10008 6.31504 8.10008 5.68504 7.71508 5.30004L4.45508 2.04004" stroke="black" stroke-width="1.125" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </summary>
                        <div id="search_list" class="content content_fix custom-scrollbar">
                            <input type="text" name="search_modal" class="search-input" placeholder="Найти" style="order: -999;">
                            <p class="search_empty" style="display: none;">Ничего не найдено</p>
                            <div class="checkbox_item" style="order: -999;">
                                <input type="radio" name="c" id="c-0" class="checkbox" value="" checked onchange="Model_change(this, 0)">
                                <label for="c-0">
                                    <span class="custom_checbox radio">
                                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="17" height="17" rx="3" fill="#A2001D" />
                                            <path d="M4.5 8.49989L7.16686 11.1667L12.5 5.83301" stroke="white" stroke-width="1.25717" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    Любая
                                </label>
                            </div>
                            <?
                            $i = 1;
                            foreach (($connect->query("SELECT * FROM brend")) as $item) { ?>
                                <div class="checkbox_item">
                                    <input type="radio" name="c" id="c-1-<?= $i ?>" class="checkbox" value="<?= $item['id'] ?>" <?= ($_GET['c'] && $_GET['c'] == $item['id']) ? "checked" : "" ?> onchange="Model_change(this, <?= $item['id'] ?>)">
                                    <label for="c-1-<?= $i ?>">
                                        <span class="custom_checbox radio">
                                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="17" height="17" rx="3" fill="#A2001D" />
                                                <path d="M4.5 8.49989L7.16686 11.1667L12.5 5.83301" stroke="white" stroke-width="1.25717" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <?= $item['name'] ?>
                                    </label>
                                </div>
                            <?
                                $i++;
                            } ?>
                        </div>
                        <?
                        if ($i > 5) {
                        ?>
                            <button type="button" class="all_btn" onclick="specs_all_btn(this)">
                                <span class="all_btn_p">Показать все</span>
                                <svg width="5" height="10" viewBox="0 0 5 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 3L4 6L1 9" stroke="#A2001D" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        <?
                        }
                        ?>
                    </details>
                    <details id="model_list" class="filter_item filter_item_order <?= isset($_GET['c']) ? "" : "disabled" ?>" <?= isset($_GET['c']) ? "open" : "" ?>>
                        <summary>
                            <p>Модель</p>
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.45508 9.96004L7.71508 6.70004C8.10008 6.31504 8.10008 5.68504 7.71508 5.30004L4.45508 2.04004" stroke="black" stroke-width="1.125" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </summary>
                        <div class="model_list">
                            <? include('pages/catalog_model_list.php'); ?>
                        </div>
                    </details>
                    <details class="filter_item filter_item_order" open>
                        <summary>
                            <p>Кузов</p>
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.45508 9.96004L7.71508 6.70004C8.10008 6.31504 8.10008 5.68504 7.71508 5.30004L4.45508 2.04004" stroke="black" stroke-width="1.125" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </summary>
                        <div class="content content_fix custom-scrollbar">
                            <?
                            $i = 1;

                            if (isset($_GET['c3'])) {
                                $c3 = explode(",", $_GET['c3']);
                            }
                            foreach (($connect->query("SELECT * FROM body")) as $item) { ?>
                                <div class="checkbox_item">
                                    <input type="checkbox" name="c3" id="c-3-<?= $i ?>" class="checkbox" value="<?= $item['id'] ?>" <?= ($_GET['c3'] && in_array($item['id'], $c3)) ? "checked" : "" ?>>
                                    <label for="c-3-<?= $i ?>">
                                        <span class="custom_checbox">
                                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="17" height="17" rx="3" fill="#A2001D" />
                                                <path d="M4.5 8.49989L7.16686 11.1667L12.5 5.83301" stroke="white" stroke-width="1.25717" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <?= $item['name'] ?>
                                    </label>
                                </div>
                            <?
                                $i++;
                            } ?>
                        </div>
                        <?
                        if ($i > 5) {
                        ?>
                            <button type="button" class="all_btn" onclick="specs_all_btn(this)">
                                <span class="all_btn_p">Показать все</span>
                                <svg width="5" height="10" viewBox="0 0 5 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 3L4 6L1 9" stroke="#A2001D" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        <? } ?>
                    </details>
                    <details class="filter_item" open>
                        <summary>
                            <p>Цена</p>
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.45508 9.96004L7.71508 6.70004C8.10008 6.31504 8.10008 5.68504 7.71508 5.30004L4.45508 2.04004" stroke="black" stroke-width="1.125" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </summary>
                        <div class="content">
                            <div class="table">
                                <input class="input-number" type="text" name="price-min" placeholder="от, ₽" min="0" value="<?= $_GET['price-min'] ?? '' ?>" autocomplete="off">
                                <div class="line"></div>
                                <input class="input-number" type="text" name="price-max" placeholder="до" min="1" value="<?= $_GET['price-max'] ?? '' ?>" autocomplete="off">
                            </div>
                        </div>
                    </details>
                    <details class="filter_item" open>
                        <summary>
                            <p>Мощность</p>
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.45508 9.96004L7.71508 6.70004C8.10008 6.31504 8.10008 5.68504 7.71508 5.30004L4.45508 2.04004" stroke="black" stroke-width="1.125" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </summary>
                        <div class="content">
                            <div class="table">
                                <input class="input-number" type="text" name="power-min" placeholder="от, л.с." min="0" value="<?= $_GET['power-min'] ?? '' ?>" autocomplete="off">
                                <div class="line"></div>
                                <input class="input-number" type="text" name="power-max" placeholder="до" min="1" value="<?= $_GET['power-max'] ?? '' ?>" autocomplete="off">
                            </div>
                        </div>
                    </details>
                    <details class="filter_item" open>
                        <summary>
                            <p>Объем</p>
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.45508 9.96004L7.71508 6.70004C8.10008 6.31504 8.10008 5.68504 7.71508 5.30004L4.45508 2.04004" stroke="black" stroke-width="1.125" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </summary>
                        <div class="content">
                            <div class="table">
                                <input class="input-number" type="text" name="volume-min" placeholder="от, л." min="0" step="0.1" max="10" value="<?= $_GET['volume-min'] ?? '' ?>" autocomplete="off">
                                <div class="line"></div>
                                <input class="input-number" type="text" name="volume-max" placeholder="до" min="0.1" step="0.1" max="10" value="<?= $_GET['volume-max'] ?? '' ?>" autocomplete="off">
                            </div>
                        </div>
                    </details>
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                    <div class="btns">
                        <!-- <button type="submit" name="filter" class="btn btn-filter">Применить</button> -->
                        <button type="button" class="btn red btn-reset">Сбросить</button>
                    </div>
                </form>
            </div>
            <button class="btn sort" onclick="Filter_open('filter_modal', this)">Фильтры</button>
        </div>
    </div>
</div>