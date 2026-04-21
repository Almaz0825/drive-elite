<?
include('connect/connect.php');
include('component/session.php');
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Драйв Элит</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/image/logo/favicon3.svg" type="image/x-icon">
</head>

<body>
    <?
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $p = explode('/', $path);
    $path = $p[2];

    if ($path == 'admin') {
        if (isset($_SESSION['user']) && $user['role'] == 2) {
            include('administrator/admin.php');
        } else {
            include('pages/403.php');
        }
    } else {
        if (isset($_SESSION['user']) && $user['role'] == 2) {
            echo '<script>document.location.href="admin"</script>';
        } else { ?>

            <div class="wrapper">
                <? include("component/header.php"); ?>

                <main>
                    <?
                    if (isset($_GET['page'])) {
                        $page = 'pages/' . $_GET['page'] . '.php';
                        if (file_exists($page)) {
                            include($page);
                        } else {
                            include('pages/home.php');
                        }
                    } else {
                        include("pages/home.php");
                    }
                    ?>
                </main>

                <? include("component/footer.php"); ?>
            </div>
    <? }
    }
    ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    <script src="assets/js/jquery.ui.touch-punch.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>