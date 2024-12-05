<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=library_management;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $ex) {
    echo "Database connection error: " . $ex->getMessage();
    exit;
}
?>
