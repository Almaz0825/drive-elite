<div class="admin">
    <header class="header-admin">
        <div class="logo">
            <img src="assets/image/logo/logo.svg" alt="">
        </div>
        <div class="settings">
            <input type="radio" name="nav-radio" id="nav-r-1" class="nav-radio" <?= (isset($_GET['p']) && $_GET['p'] == 'settings') ? "checked" : "" ?>>
            <label for="nav-r-1" class="nav-radio-label" onclick="document.location.href='?p=settings'">
                <img src="assets/image/admin_icon/settings.svg" alt="">
                <p>Настройки</p>
            </label>
            <a href="?exit" class="exit nav-radio-label">
                <img src="assets/image/admin_icon/exit.svg" alt="">
                <p>Выйти</p>
            </a>
        </div>
    </header>

    <div class="saidbar">
        <div class="nav-item">
            <input type="radio" name="nav-radio" id="nav-r-2" class="nav-radio" <?= (!isset($_GET['p']) || $_GET['p'] == 'cars') ? "checked" : "" ?>>
            <label for="nav-r-2" class="nav-radio-label" onclick="document.location.href='?p=cars'">
                <img src="assets/image/admin_icon/cars.svg" alt="">
                <p>Автомобили</p>
            </label>
        </div>
        <div class="nav-item">
            <input type="radio" name="nav-radio" id="nav-r-3" class="nav-radio" <?= (isset($_GET['p']) && $_GET['p'] == 'cat') ? "checked" : "" ?>>
            <label for="nav-r-3" class="nav-radio-label" onclick="document.location.href='?p=cat'">
                <img src="assets/image/admin_icon/category.svg" alt="">
                <p>Категории</p>
            </label>
        </div>
        <div class="nav-item">
            <input type="radio" name="nav-radio" id="nav-r-4" class="nav-radio" <?= (isset($_GET['p']) && $_GET['p'] == 'users') ? "checked" : "" ?>>
            <label for="nav-r-4" class="nav-radio-label" onclick="document.location.href='?p=users'">
                <img src="assets/image/admin_icon/users.svg" alt="">
                <p>Пользователи</p>
            </label>
        </div>
        <div class="nav-item">
            <input type="radio" name="nav-radio" id="nav-r-5" class="nav-radio" <?= (isset($_GET['p']) && $_GET['p'] == 'request') ? "checked" : "" ?>>
            <label for="nav-r-5" class="nav-radio-label" onclick="document.location.href='?p=request'">
                <img src="assets/image/admin_icon/request.svg" alt="">
                <p>Заявки</p>
            </label>
        </div>
        <div class="nav-item">
            <input type="radio" name="nav-radio" id="nav-r-6" class="nav-radio" <?= (isset($_GET['p']) && $_GET['p'] == 'drive') ? "checked" : "" ?>>
            <label for="nav-r-6" class="nav-radio-label" onclick="document.location.href='?p=drive'">
                <img src="assets/image/admin_icon/test-drive.svg" alt="">
                <p>Тест-драйвы</p>
            </label>
        </div>
    </div>

    <div class="admin-content">
        <?
        if (isset($_GET['p'])) {
            switch ($_GET['p']) {
                case 'cars':
                    include('administrator/cars.php');
                    break;

                case 'cat':
                    include('administrator/cat.php');
                    break;

                case 'users':
                    include('administrator/users.php');
                    break;

                case 'request':
                    include('administrator/request.php');
                    break;

                case 'drive':
                    include('administrator/drive.php');
                    break;

                case 'settings':
                    include('administrator/settings.php');
                    break;

                default:
                    include('administrator/cars.php');
                    break;
            }
        } else {
            include('administrator/cars.php');
        }
        ?>
    </div>
</div>