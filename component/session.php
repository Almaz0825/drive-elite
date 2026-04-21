<?
session_start();

if (isset($_SESSION['user'])) {
    $user = $connect->query("SELECT * FROM `users` WHERE `id`='" . $_SESSION['user'] . "'")->fetch();

    if ($user['role'] == 3) {
        unset($_SESSION['user']);
        echo '<script>document.location.href="?page=block"</script>';
        return;
    }

    foreach ($connect->query("SELECT * FROM `drive` WHERE `status`=1") as $item) {
        $date_item = date_create($item['date']);
        if ($date_item < date_create()) {
            $connect->query("UPDATE `drive` SET `status`=2 WHERE `id`='" . $item['id'] . "'");
        }
    }
}

if (isset($_GET['exit'])) {
    unset($_SESSION['user']);
    if ($user['role'] == 2) {
        echo '<script>document.location.href="/drive_elite"</script>';
    } else {
        echo '<script>document.location.href="?page=home"</script>';
    }
}
