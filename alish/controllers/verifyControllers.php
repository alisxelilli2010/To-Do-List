<?php
if (isset($_GET["verify"])) {
    $id = $_GET["verify"];
    foreach ($tasks as &$t) {
        if ($t["id"] == $id) {
            $t["verify"] = 1;
        }
    }
    file_put_contents($db_file, json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}