<?php
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $tasks = array_filter($tasks, fn($t) => $t["id"] != $id);
    file_put_contents($db_file, json_encode(array_values($tasks), JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}