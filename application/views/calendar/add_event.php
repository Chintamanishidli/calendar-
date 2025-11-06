<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="form-container">
  <h2>Add Event</h2>
  <form method="POST" action="/calendar-app/public/add-event">
    <label>Event Title:</label>
    <input type="text" name="title" required>
    <label>Date:</label>
    <input type="date" name="event_date" required>
    <button type="submit">Add Event</button>
  </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>