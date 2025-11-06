<?php
require_once __DIR__ . '/../Config/Database.php';

class CalendarModel
{
  private $conn;
  private $table = 'events';

  public function __construct()
  {
    $database = new Database();
    $this->conn = $database->connect();
  }

  public function getEvents()
  {
    $query = "SELECT * FROM " . $this->table . " ORDER BY event_date";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function addEvent($title, $date)
  {
    $query = "INSERT INTO " . $this->table . " (title, event_date) VALUES (:title, :event_date)";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':event_date', $date);
    return $stmt->execute();
  }
}
