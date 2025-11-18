<?php

require_once 'controllers/Database.php';

require_once 'models/LecturerModels.php';
require_once 'models/CourseModel.php';

require_once 'controllers/LecturerController.php';
require_once 'controllers/CourseController.php';    

$database = new Database();
$db = $database->getConnection();

$route = $_GET['route'] ?? 'lecturers/index';

$parts = explode('/', $route);
$controller_name = $parts[0] ?? 'lecturers';
$action = $parts[1] ?? 'index';

switch ($controller_name) {
    case 'lecturers':
        $controller = new LecturerController($db);
        break;
    case 'courses': 
        $controller = new CourseController($db);
        break;
    default:
        $controller = new LecturerController($db);
        $action = 'index';
        break;
}

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    header("Location: index.php?route=lecturers");
    exit();
}
?>