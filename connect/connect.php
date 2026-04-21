<?
try {
    $connect = new PDO("mysql:host=localhost;dbname=drive_elite", 'root', '');
} catch (PDOException $e) {
    die($e);
}
