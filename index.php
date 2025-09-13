<?php
include 'db_connection.php';

// Stats
$totalTasks = $conn->query("SELECT COUNT(*) as count FROM tasks")->fetch_assoc()['count'];
$pendingTasks = $conn->query("SELECT COUNT(*) as count FROM tasks WHERE status='pending'")->fetch_assoc()['count'];
$completedTasks = $conn->query("SELECT COUNT(*) as count FROM tasks WHERE status='completed'")->fetch_assoc()['count'];

// Fetch tasks
$tasks = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
$statusMsg = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>To-Do Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <style>
    body { background: #f6f8fa; font-family: Inter, "Segoe UI", Roboto, Arial; padding: 30px; }
    .card { border-radius: 12px; box-shadow: 0 6px 18px rgba(33,37,41,0.08); }
    .stat { padding: 18px; border-radius: 10px; background: #ffffff; text-align:center; }
    .stat h5 { margin-bottom: 8px; color:#6c757d; font-weight:600; }
    .stat .num { font-size: 24px; font-weight:700; color:#212529; }
    .btn-add { border-radius: 10px; padding: 10px 16px; font-weight:600; }
    table th { background: #343a40; color: #fff; }
    .table tbody tr td { vertical-align: middle; }
    .badge-pending { background:#ffc107; color:#212529; }
    .badge-completed { background:#28a745; }
    /* Modal custom */
    .modal-header { border-bottom: none; }
    .modal-content { border-radius: 12px; }
    .form-control:focus { box-shadow: none; border-color: #6c63ff; }
  </style>
</head>
<body>

<div class="container">
  <div class="mb-4 d-flex justify-content-between align-items-center">
    <h2 class="m-0">To-Do List Dashboard</h2>
    <button class="btn btn-success btn-add" data-toggle="modal" data-target="#addTaskModal">
      <svg style="height:18px;vertical-align:middle;margin-right:6px" viewBox="0 0 16 16" fill="currentColor"><path d="M8 7v6m-3-3h6" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      Add New Task
    </button>
  </div>

  <?php if ($statusMsg): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($statusMsg); ?></div>
  <?php endif; ?>

  <div class="row mb-4">
    <div class="col-md-4">
      <div class="stat">
        <h5>Total Tasks</h5>
        <div class="num"><?php echo $totalTasks; ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat">
        <h5>Pending</h5>
        <div class="num"><?php echo $pendingTasks; ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat">
        <h5>Completed</h5>
        <div class="num"><?php echo $completedTasks; ?></div>
      </div>
    </div>
  </div>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th style="width:25%;">Title</th>
            <th>Description</th>
            <th style="width:12%;">Status</th>
            <th style="width:18%;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if($tasks && $tasks->num_rows > 0): ?>
            <?php while($row = $tasks->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
                <td>
                  <?php if($row['status']=='pending'): ?>
                    <span class="badge badge-pill badge-pending">Pending</span>
                  <?php else: ?>
                    <span class="badge badge-pill badge-completed">Completed</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($row['status'] == 'pending'): ?>
                    <a href="update_task.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Complete</a>
                  <?php endif; ?>
                  <a href="delete_task.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this task?');" class="btn btn-sm btn-outline-danger">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No tasks yet. Add your first task!</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="addTaskForm" action="add_task.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="addTaskLabel">Add New Task</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id="formAlert" class="alert alert-danger" style="display:none"></div>

          <div class="form-group">
            <label for="taskTitle">Title <small class="text-muted">(required)</small></label>
            <input id="taskTitle" name="title" type="text" class="form-control" maxlength="255" required placeholder="Write a short title">
          </div>

          <div class="form-group">
            <label for="taskDesc">Description</label>
            <textarea id="taskDesc" name="description" rows="4" class="form-control" placeholder="Optional details..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
          <button id="saveBtn" type="submit" class="btn btn-success">Save Task</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- jQuery & Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Small JS: focus input when modal opens and simple client validation -->
<script>
  $('#addTaskModal').on('shown.bs.modal', function () {
    $('#taskTitle').trigger('focus');
    $('#formAlert').hide();
  });

  // Optional: client-side validation to show friendly message (extra)
  $('#addTaskForm').on('submit', function(e) {
    var title = $('#taskTitle').val().trim();
    if (!title) {
      e.preventDefault();
      $('#formAlert').text('Please enter a title for the task.').show();
      $('#taskTitle').focus();
      return false;
    }
    // allow form to submit normally (page will reload and show updated table)
    return true;
  });
</script>

</body>
</html>
