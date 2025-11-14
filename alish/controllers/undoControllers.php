<?php
if (isset($_GET["undo"])) {
    $id = $_GET["undo"];
    foreach ($tasks as &$t) {
        if ($t["id"] == $id) {
            $t["verify"] = 0;
        }
    }
    file_put_contents($db_file, json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}