<?
if (isset($_SESSION['user'])) {
    include('pages/403.php');
    return;
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $flag = true;
    $errors = [
        '<p class="error">Введите данные</p>',
        '<p class="error">Вы не зарегистрированы</p>',
        '<p class="error">Неверный пароль</p>',
        '<p class="error">Неверный формат почты</p>'
    ];
}
?>

<div class="form container mt-80">
    <div class="title">
        <h2>Авторизация</h2>
        <div class="line"></div>
    </div>
    <form method="post">
        <div class="input">
            <label for="email-1">Почта</label>
            <input type="email" name="email" id="email-1" class="input-item" maxlength="50">
            <?
            if (isset($_POST['login'])) {
                if (empty($email)) {
                    $flag = false;
                    echo $errors[0];
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $flag = false;
                    echo $errors[3];
                } else {
                    $res = $connect->query("SELECT * FROM `users` WHERE `email`='$email'")->fetchColumn();
                    if ($res == 0) {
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
            if (isset($_POST['login'])) {
                if (empty($password)) {
                    $flag = false;
                    echo $errors[0];
                } else {
                    $result = $connect->query("SELECT * FROM `users` WHERE `email`='$email'")->fetch();
                    if (!password_verify($password, $result['password'])) {
                        $flag = false;
                        echo $errors[2];
                    }
                }
            }
            ?>
        </div>
        <a href="?page=reg">Нет аккаунта?</a>
        <input type="submit" name="login" value="Авторизоваться" class="btn">
    </form>
</div>

<?
if (isset($_POST['login'])) {
    if ($flag) {
        $res = $connect->query("SELECT * FROM `users` WHERE `email`='$email'")->fetch();
        $_SESSION['user'] = $res['id'];
        if ($res['role'] == 2) {
            echo '<script>document.location.href="admin"</script>';
        } elseif ($res['role'] == 1) {
            // echo '<script>document.location.href="?page=account"</script>';
            echo '<script>history.go(-2)</script>';
        }
    }
}
?>