<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION["name"] ?? "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Weekly Planner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="app">
  <div class="app-header">
    <h1>Hello, <?php echo htmlspecialchars($name); ?>!</h1>
    <a href="logout.php" class="btn-secondary logout-btn">Logout</a>
  </div>



    <!-- WEEKLY TABLE -->
    <div class="table-wrapper">
      <table id="planner">
        <thead>
          <tr>
            <th class="task-col">Tasks</th>
            <th>M</th>
            <th>T</th>
            <th>W</th>
            <th>Th</th>
            <th>F</th>
            <th>S</th>
            <th>Su</th>
            <th class="actions-col">
              <button id="addTaskBtn" class="btn-primary">+ Add Task</button>
            </th>
          </tr>
        </thead>
        <tbody id="taskBody">
          <!-- rows injected by JS -->
        </tbody>
      </table>
    </div>

    <!-- REMINDERS SECTION -->
    <div class="reminders">
      <div class="reminders-header">
        <h2>Reminders</h2>
        <button id="addReminderBtn" class="btn-primary btn-small">
          + Add Reminder
        </button>
      </div>
      <ul id="reminderList" class="reminder-list">
        <!-- reminders injected by JS -->
      </ul>
    </div>

    <!-- NOTES SECTION -->
    <div class="notes-section">
      <div class="notes-header">
        <h2>Notes</h2>
      </div>
      <textarea id="notesArea" placeholder="Write whatever is on your mind..."></textarea>
    </div>
  </div>

  <!-- TASK MODAL -->
  <div id="taskModal" class="modal hidden">
    <div class="modal-backdrop"></div>
    <div class="modal-content">
      <h2>Add New Task</h2>
      <form id="taskForm">
        <label class="field">
          <span>What would you like to call your task name?</span>
          <input type="text" id="taskName" placeholder="e.g. Workout" required />
        </label>

        <p class="field-label">Track on days:</p>
        <div class="day-checkboxes">
          <label><input type="checkbox" value="0" checked /> M</label>
          <label><input type="checkbox" value="1" checked /> T</label>
          <label><input type="checkbox" value="2" checked /> W</label>
          <label><input type="checkbox" value="3" checked /> Th</label>
          <label><input type="checkbox" value="4" checked /> F</label>
          <label><input type="checkbox" value="5" checked /> S</label>
          <label><input type="checkbox" value="6" checked /> Su</label>
        </div>

        <p class="helper">
          Uncheck any days you don’t want to track for this task. They’ll be blacked out in the grid.
        </p>

        <div class="modal-actions">
          <button type="button" id="cancelTaskBtn" class="btn-secondary">
            Cancel
          </button>
          <button type="submit" class="btn-primary">Save Task</button>
        </div>
      </form>
    </div>
  </div>

  <!-- REMINDER MODAL -->
  <div id="reminderModal" class="modal hidden">
    <div class="modal-backdrop"></div>
    <div class="modal-content">
      <h2>Add Reminder</h2>
      <form id="reminderForm">
        <label class="field">
          <span>Reminder</span>
          <input
            type="text"
            id="reminderText"
            placeholder="e.g. Submit lab report"
            required
          />
        </label>

        <label class="field">
          <span>Due date (optional)</span>
          <input type="date" id="reminderDate" />
        </label>

        <label class="field checkbox-field">
          <input type="checkbox" id="reminderPriority" />
          <span>Mark as priority (pin to top)</span>
        </label>

        <div class="modal-actions">
          <button type="button" id="cancelReminderBtn" class="btn-secondary">
            Cancel
          </button>
          <button type="submit" class="btn-primary">Save Reminder</button>
        </div>
      </form>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>
