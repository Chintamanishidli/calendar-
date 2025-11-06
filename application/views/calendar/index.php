<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="calendar-container">
  <h2>📅 My Calendar</h2>
  <a href="/calendar-app/public/add-event" class="btn">Add Event</a>
  <table class="calendar-table">
    <tr>
      <th>Event</th>
      <th>Date</th>
    </tr>
    <?php foreach ($events as $event): ?>
      <tr>
        <td><?= htmlspecialchars($event['title']) ?></td>
        <td><?= htmlspecialchars($event['event_date']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>