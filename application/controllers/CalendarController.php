<?php
require_once __DIR__ . '/../Models/CalendarModel.php';

class CalendarController
{
  public function index()
  {
    $model = new CalendarModel();
    $events = $model->getEvents();
    include __DIR__ . '/../Views/calendar/index.php';
  }

  public function addEvent()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $title = $_POST['title'];
      $date = $_POST['event_date'];
      $model = new CalendarModel();
      $model->addEvent($title, $date);
      header("Location: /calendar-app/public/index.php");
    } else {
      include __DIR__ . '/../Views/calendar/add_event.php';
    }
  }
}
