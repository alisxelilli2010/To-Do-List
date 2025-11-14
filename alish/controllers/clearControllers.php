<?php
if (isset($_GET["clear"])) {
    file_put_contents($db_file, "");
    header("Location: index.php");
    exit;
}