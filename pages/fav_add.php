<?
try {
    $connect = new PDO("mysql:host=localhost;dbname=drive_elite", 'root', '');
} catch (PDOException $e) {
    die($e);
}

session_start();
$user = $_SESSION['user'];
if (isset($_POST['fav'])) {
    if ($_POST['fav'] == 2) {
        $connect->query("INSERT INTO `favorite`(`product_id`, `user_id`) VALUES ('" . $_POST['product_id'] . "','$user')");
    } else {
        $connect->query("DELETE FROM `favorite` WHERE `product_id`='" . $_POST['product_id'] . "' AND `user_id`='$user'");
    }
}
