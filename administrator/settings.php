<?
if (isset($_POST['setting'])) {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password_old = trim($_POST['password-old']);
    $password_new = trim($_POST['password-new']);
    $password_newR = trim($_POST['password-newR']);

    $flag = true;

    $error = [
        '<p class="error">Введите данные</p>',
        '<p class="error">Некорректный формат почты</p>',
        '<p class="error">Данная почта уже зарегистрирована</p>',
        '<p class="error">Неверный пароль</p>',
        '<p class="error">Пароли не совпадают</p>'
    ];
}
?>

<div class="admin_setting">
    <h2>Настройки</h2>
    <form method="post" class="account_setting">
        <div class="account_personal">
            <div class="input-label-gray">
                <label for="name">Имя</label>
                <input type="text" name="name" id="name" value="<?= $name ?? $user['name'] ?>" placeholder="Добавить" maxlength="50">
            </div>
            <div class="input-label-gray">
                <label for="surname">Фамилия</label>
                <input type="text" name="surname" id="surname" value="<?= $surname ?? $user['surname'] ?>" placeholder="Добавить" maxlength="50">
            </div>
            <div class="input-label-gray">
                <label for="phone">Телефон</label>
                <input type="tel" name="phone" id="phone" value="<?= $phone ?? $user['phone'] ?>" placeholder="Добавить" minlength="18" maxlength="18">
            </div>
            <div class="input-label-gray">
                <label for="email">Почта</label>
                <input type="text" name="email" id="email" value="<?= $email ?? $user['email'] ?>" placeholder="Добавить" maxlength="100">
                <?
                if (isset($_POST['setting'])) {
                    if (empty($email)) {
                        $flag = false;
                        echo $error[0];
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $flag = false;
                        echo $error[1];
                    } elseif ($connect->query("SELECT * FROM `users` WHERE `email`='$email' AND `email`!='" . $user['email'] . "'")->rowCount() > 0) {
                        $flag = false;
                        echo $error[2];
                    }
                }
                ?>
            </div>
        </div>
        <div class="account_password">
            <div class="input-label-gray">
                <label>Смена пароля</label>
                <input type="password" name="password-old" id="password-old" placeholder="Введите старый пароль" autocomplete="new-password" value="<?= $password_old ?? '' ?>" minlength="6" maxlength="50">
                <?
                if (isset($_POST['setting'])) {
                    if (empty($password_old) && (!empty($password_new) || !empty($password_newR))) {
                        $flag = false;
                        echo $error[0];
                    } elseif (!empty($password_old) && !password_verify($password_old, $user['password'])) {
                        $flag = false;
                        echo $error[3];
                    }
                }
                ?>
                <input type="password" name="password-new" id="password-new" placeholder="Введите новый пароль" value="<?= $password_new ?? '' ?>" minlength="6" maxlength="50">
                <?
                if (isset($_POST['setting'])) {
                    if (empty($password_new) && (!empty($password_old) || !empty($password_newR))) {
                        $flag = false;
                        echo $error[0];
                    }
                }
                ?>
                <input type="password" name="password-newR" id="password-newR" placeholder="Повторите новый пароль" value="<?= $password_newR ?? '' ?>" minlength="6" maxlength="50">
                <?
                if (isset($_POST['setting'])) {
                    if (empty($password_newR) && (!empty($password_old) || !empty($password_new))) {
                        $flag = false;
                        echo $error[0];
                    } elseif ($password_new != $password_newR) {
                        $flag = false;
                        echo $error[4];
                    }
                }
                ?>
            </div>
        </div>
        <button type="submit" name="setting" class="btn red">Сохранить изменения</button>
    </form>
</div>

<?
if (isset($_POST['setting'])) {
    if ($flag) {
        $pass = $password_new ? password_hash($password_new, PASSWORD_BCRYPT) : $user['password'];
        $connect->query("UPDATE `users` 
        SET
        " . ($name ? "`name`='$name'," : "`name`=null,") . "
        " . ($surname ? "`surname`='$surname'," : "`surname`=null,") . "
        " . ($phone ? "`phone`='$phone'," : "`phone`=null,") . "
        `email`='$email',
        `password`='$pass'
        WHERE `id`=" . $user['id'] . "");
        echo '<script>document.location.href="admin?p=settings"</script>';
    }
}
?>