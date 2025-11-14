<?php

if (isset($_POST["add"])) {
    $name = trim($_POST["task"]);
    if ($name !== "") {
        $tasks[] = [
            "id" => time(),
            "name" => $name,
            "verify" => 0
        ];
        file_put_contents($db_file, json_encode($tasks, JSON_PRETTY_PRINT));
    }
    header("Location: index.php");
    exit;
}