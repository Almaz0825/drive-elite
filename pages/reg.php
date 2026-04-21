<?
if (isset($_SESSION['user'])) {
    include('pages/403.php');
    return;
}
if (isset($_POST['reg'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $passwordR = $_POST['passwordR'];

    $flag = true;
    $errors = [
        '<p class="error">Введите данные</p>',
        '<p class="error">Вы уже зарегистрированы</p>',
        '<p class="error">Пароли не совпадают</p>',
        '<p class="error">Неверный формат почты</p>'
    ];
}
?>

<div class="form container mt-80">
    <div class="title">
        <h2>Регистрация</h2>
        <div class="line"></div>
    </div>
    <form method="post">
        <div class="input">
            <label for="email-1">Почта</label>
            <input type="email" name="email" id="email-1" class="input-item" maxlength="100">
            <?
            if (isset($_POST['reg'])) {
                if (empty($email)) {
                    $flag = false;
                    echo $errors[0];
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $flag = false;
                    echo $errors[3];
                } else {
                    $res = $connect->query("SELECT * FROM `users` WHERE `email`='$email'")->fetchColumn();
                    if ($res > 0) {
                        $flag = false;
                        echo $errors[1];
                    }
                }
            }
            ?>
        </div>
        <div class="input">
            <label for="pass-1">Пароль</label>
            <input type="password" name="password" id="pass-1" class="input-item" maxlength="50">
            <?
            if (isset($_POST['reg'])) {
                if (empty($password)) {
                    $flag = false;
                    echo $errors[0];
                }
            }
            ?>
        </div>
        <div class="input">
            <label for="pass-2">Потверждение пароля</label>
            <input type="password" name="passwordR" id="pass-2" class="input-item" maxlength="50">
            <?
            if (isset($_POST['reg'])) {
                if (empty($password)) {
                    $flag = false;
                    echo $errors[0];
                } elseif ($password != $passwordR) {
                    $flag = false;
                    echo $errors[2];
                }
            }
            ?>
        </div>
        <a href="?page=login">Есть аккаунт?</a>
        <input type="submit" name="reg" value="Зарегистрироваться" class="btn">
    </form>
</div>

<?
if (isset($_POST['reg'])) {
    if ($flag) {
        $password = password_hash($password, PASSWORD_BCRYPT);
        $connect->query("INSERT INTO `users`(`email`, `password`, `role`) 
        VALUES ('$email','$password','1')");
        echo '<script>document.location.href="?page=login"</script>';
    }
}
?>