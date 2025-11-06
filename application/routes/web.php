<?php
require_once __DIR__ . '/../app/Controllers/CalendarController.php';

$controller = new CalendarController();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
  case '/calendar-app/public/index.php':
  case '/calendar-app/public/':
    $controller->index();
    break;

  case '/calendar-app/public/add-event':
    $controller->addEvent();
    break;

  default:
    echo "404 Page Not Found";
    break;
}
