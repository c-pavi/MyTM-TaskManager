// ---------- STATE ----------
let plannerState = {
  tasks: [],       // { id, name, activeDays:[0..6], daysDone:[bool x7] }
  reminders: [],   // { id, text, date, priority, completed }
  notes: ""        // string
};

let nextTaskId = 1;
let nextReminderId = 1;

// ---------- DOM ELEMENTS ----------
const taskBody        = document.getElementById("taskBody");
const addTaskBtn      = document.getElementById("addTaskBtn");
const taskModal       = document.getElementById("taskModal");
const taskForm        = document.getElementById("taskForm");
const cancelTaskBtn   = document.getElementById("cancelTaskBtn");
const reminderList    = document.getElementById("reminderList");
const addReminderBtn  = document.getElementById("addReminderBtn");
const reminderModal   = document.getElementById("reminderModal");
const reminderForm    = document.getElementById("reminderForm");
const cancelRemBtn    = document.getElementById("cancelReminderBtn");
const notesArea       = document.getElementById("notesArea");

// ---------- SERVER HELPERS ----------
async function loadFromServer() {
  try {
    const res = await fetch("planner_load.php");
    if (!res.ok) throw new Error("load failed");
    const data = await res.json();

    plannerState = {
      tasks: data.tasks || [],
      reminders: data.reminders || [],
      notes: data.notes || ""
    };

    // Set next IDs so we don't clash
    nextTaskId =
      (plannerState.tasks.reduce((max, t) => Math.max(max, t.id || 0), 0) || 0) + 1;
    nextReminderId =
      (plannerState.reminders.reduce((max, r) => Math.max(max, r.id || 0), 0) || 0) + 1;

    renderAll();
  } catch (err) {
    console.error("Error loading planner:", err);
    // If something breaks, still render empty default
    renderAll();
  }
}

let saveTimeout = null;
function scheduleSave() {
  // Debounce so we don't spam the server on every single click instantly
  if (saveTimeout) clearTimeout(saveTimeout);
  saveTimeout = setTimeout(saveToServer, 400);
}

async function saveToServer() {
  try {
    await fetch("planner_save.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(plannerState)
    });
  } catch (err) {
    console.error("Error saving planner:", err);
  }
}

// ---------- RENDERING ----------
function renderAll() {
  renderTasks();
  renderReminders();
  renderNotes();
}

function renderTasks() {
  taskBody.innerHTML = "";

  if (plannerState.tasks.length === 0) {
    const row = document.createElement("tr");
    const cell = document.createElement("td");
    cell.colSpan = 9;
    cell.className = "empty-row";
    cell.textContent = "No tasks yet. Let's make one by clicking “+ Add Task” to get started.";
    row.appendChild(cell);
    taskBody.appendChild(row);
    return;
  }

  plannerState.tasks.forEach(task => {
    const tr = document.createElement("tr");

    // Task name column
    const nameTd = document.createElement("td");
    nameTd.className = "task-name";
    nameTd.textContent = task.name;
    tr.appendChild(nameTd);

    // Ensure activeDays and daysDone are arrays (handle legacy/corrupted data)
    if (!Array.isArray(task.activeDays)) {
      task.activeDays = [];
    }
    if (!Array.isArray(task.daysDone)) {
      task.daysDone = [false, false, false, false, false, false, false];
    }
    // Ensure daysDone has 7 elements
    while (task.daysDone.length < 7) {
      task.daysDone.push(false);
    }

    // Day cells (0–6)
    for (let d = 0; d < 7; d++) {
      const td = document.createElement("td");
      const btn = document.createElement("button");
      btn.classList.add("day-cell");

      const isActive = task.activeDays.includes(d);
      const isDone   = task.daysDone[d] || false;

      if (!isActive) {
        btn.classList.add("disabled");
      } else if (isDone) {
        btn.classList.add("done");
      }

      btn.addEventListener("click", () => {
        if (!isActive) return;
        task.daysDone[d] = !task.daysDone[d];
        renderTasks();
        scheduleSave();
      });

      td.appendChild(btn);
      tr.appendChild(td);
    }

    // Actions (delete)
    const actionsTd = document.createElement("td");
    actionsTd.className = "task-actions";

    const delBtn = document.createElement("button");
    delBtn.className = "task-action-btn delete-btn";
    delBtn.textContent = "Delete";
    delBtn.addEventListener("click", () => {
      plannerState.tasks = plannerState.tasks.filter(t => t.id !== task.id);
      renderTasks();
      scheduleSave();
    });

    actionsTd.appendChild(delBtn);
    tr.appendChild(actionsTd);

    taskBody.appendChild(tr);
  });
}

function renderReminders() {
  reminderList.innerHTML = "";

  if (plannerState.reminders.length === 0) {
    const li = document.createElement("li");
    li.className = "empty-reminder";
    li.textContent = "No reminders yet. Let's add one to keep track of important tasks.";
    reminderList.appendChild(li);
    return;
  }

  // Priority items on top
  const sorted = [...plannerState.reminders].sort((a, b) => {
    if (a.priority === b.priority) return 0;
    return a.priority ? -1 : 1;
  });

  sorted.forEach(rem => {
    const li = document.createElement("li");
    li.className = "reminder-item";
    if (rem.priority) li.classList.add("priority");
    if (rem.completed) li.classList.add("completed");

    const left = document.createElement("div");
    left.className = "reminder-check";

    const checkbox = document.createElement("input");
    checkbox.type = "checkbox";
    checkbox.checked = rem.completed;
    checkbox.addEventListener("change", () => {
      rem.completed = checkbox.checked;
      renderReminders();
      scheduleSave();
    });

    const main = document.createElement("div");
    main.className = "reminder-main";

    const text = document.createElement("div");
    text.className = "reminder-text";
    text.textContent = rem.text;

    main.appendChild(text);

    if (rem.date) {
      const dateSpan = document.createElement("span");
      dateSpan.className = "reminder-date";
      dateSpan.textContent = `Due: ${rem.date}`;
      main.appendChild(dateSpan);
    }

    left.appendChild(checkbox);
    left.appendChild(main);

    const right = document.createElement("div");
    right.className = "reminder-side";

    if (rem.priority) {
      const pill = document.createElement("span");
      pill.className = "reminder-pill";
      pill.textContent = "Priority";
      right.appendChild(pill);
    }

    const delBtn = document.createElement("button");
    delBtn.className = "reminder-delete-btn";
    delBtn.textContent = "Delete";
    delBtn.addEventListener("click", () => {
      plannerState.reminders = plannerState.reminders.filter(r => r.id !== rem.id);
      renderReminders();
      scheduleSave();
    });

    right.appendChild(delBtn);

    li.appendChild(left);
    li.appendChild(right);

    reminderList.appendChild(li);
  });
}

function renderNotes() {
  notesArea.value = plannerState.notes || "";
}

// ---------- MODALS ----------
function openTaskModal() {
  taskModal.classList.remove("hidden");
}

function closeTaskModal() {
  taskModal.classList.add("hidden");
  taskForm.reset();
}

function openReminderModal() {
  reminderModal.classList.remove("hidden");
}

function closeReminderModal() {
  reminderModal.classList.add("hidden");
  reminderForm.reset();
}

// ---------- EVENT LISTENERS ----------

// Tasks
addTaskBtn.addEventListener("click", openTaskModal);
cancelTaskBtn.addEventListener("click", closeTaskModal);

taskForm.addEventListener("submit", e => {
  e.preventDefault();
  const nameInput = document.getElementById("taskName");
  const checkboxes = taskForm.querySelectorAll(".day-checkboxes input[type='checkbox']");

  const name = nameInput.value.trim();
  if (!name) return;

  const activeDays = [];
  for (const cb of checkboxes) {
    if (cb.checked) activeDays.push(parseInt(cb.value, 10));
  }

  const newTask = {
    id: nextTaskId++,
    name,
    activeDays,
    daysDone: [false, false, false, false, false, false, false]
  };

  plannerState.tasks.push(newTask);
  renderTasks();
  scheduleSave();
  closeTaskModal();
});

// Reminders
addReminderBtn.addEventListener("click", openReminderModal);
cancelRemBtn.addEventListener("click", closeReminderModal);

reminderForm.addEventListener("submit", e => {
  e.preventDefault();
  const textInput = document.getElementById("reminderText");
  const dateInput = document.getElementById("reminderDate");
  const priorityInput = document.getElementById("reminderPriority");

  const text = textInput.value.trim();
  const date = dateInput.value || "";
  const priority = priorityInput.checked;

  if (!text) return;

  const newReminder = {
    id: nextReminderId++,
    text,
    date,
    priority,
    completed: false
  };

  plannerState.reminders.push(newReminder);
  renderReminders();
  scheduleSave();
  closeReminderModal();
});

// Notes
notesArea.addEventListener("input", () => {
  plannerState.notes = notesArea.value;
  scheduleSave();
});

// Close modals when clicking backdrop
taskModal.addEventListener("click", e => {
  if (e.target === taskModal || e.target.classList.contains("modal-backdrop")) {
    closeTaskModal();
  }
});
reminderModal.addEventListener("click", e => {
  if (e.target === reminderModal || e.target.classList.contains("modal-backdrop")) {
    closeReminderModal();
  }
});

// ---------- INIT ----------
document.addEventListener("DOMContentLoaded", () => {
  loadFromServer();
});
