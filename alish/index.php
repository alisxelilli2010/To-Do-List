<?php
$db_file = "config/app.php";

if (file_exists($db_file)) {
    $json = file_get_contents($db_file);
    $tasks = $json ? json_decode($json, true) : [];
} else {
    $tasks = [];
}

require_once 'controllers/addControllers.php';

require_once 'controllers/deleteControllers.php';

require_once 'controllers/verifyControllers.php';

require_once 'controllers/undoControllers.php';

require_once 'controllers/clearControllers.php';

?>

<?php
require_once 'pages/tasks.php';
?>