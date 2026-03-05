<?php
require_once '../includes/db.php';
if (!isLoggedIn() || !isAdmin()) redirect('../index.php');

// Toggle active/inactive
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn->query("UPDATE surveys SET is_active = NOT is_active WHERE id=$id");
    redirect('surveys.php');
}

// Delete survey
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM surveys WHERE id=$id");
    redirect('surveys.php');
}

$pageTitle = 'Manage Surveys';
$isAdminPage = true;
include '../includes/header.php';

$surveys = $conn->query("
    SELECT s.*, u.username,
           COUNT(DISTINCT q.id) as question_count,
           COUNT(DISTINCT r.id) as response_count
    FROM surveys s
    LEFT JOIN users u ON s.created_by = u.id
    LEFT JOIN questions q ON q.survey_id = s.id
    LEFT JOIN responses r ON r.survey_id = s.id
    GROUP BY s.id
    ORDER BY s.created_at DESC
");
?>

<div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-start;">
  <div>
    <h2>Manage Surveys</h2>
    <p>Create, edit, and monitor all surveys</p>
  </div>
  <a href="create_survey.php" class="btn btn-primary">➕ New Survey</a>
</div>

<div class="card">
<?php if ($surveys->num_rows === 0): ?>
  <div style="text-align:center; padding:3rem; color:var(--gray);">
    No surveys yet. <a href="create_survey.php" style="color:var(--teal);">Create your first one →</a>
  </div>
<?php else: ?>
<table>
  <thead>
    <tr>
      <th>Title</th>
      <th>Questions</th>
      <th>Responses</th>
      <th>Status</th>
      <th>Created</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php while ($s = $surveys->fetch_assoc()): ?>
  <tr>
    <td>
      <strong><?= htmlspecialchars($s['title']) ?></strong>
      <div style="font-size:0.8rem; color:var(--gray);">by <?= htmlspecialchars($s['username']) ?></div>
    </td>
    <td><?= $s['question_count'] ?></td>
    <td><?= $s['response_count'] ?></td>
    <td>
      <span class="badge <?= $s['is_active'] ? 'badge-green' : 'badge-red' ?>">
        <?= $s['is_active'] ? 'Active' : 'Inactive' ?>
      </span>
    </td>
    <td style="font-size:0.85rem; color:var(--gray);"><?= date('d M Y', strtotime($s['created_at'])) ?></td>
    <td>
      <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
        <a href="../results.php?id=<?= $s['id'] ?>" class="btn btn-secondary btn-sm">📊 Results</a>
        <a href="edit_survey.php?id=<?= $s['id'] ?>" class="btn btn-secondary btn-sm">✏️ Edit</a>
        <a href="surveys.php?toggle=<?= $s['id'] ?>" class="btn btn-secondary btn-sm"
           onclick="return confirm('Toggle survey status?')">
          <?= $s['is_active'] ? '⏸ Pause' : '▶ Activate' ?>
        </a>
        <a href="surveys.php?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this survey and ALL its responses? This cannot be undone.')">🗑</a>
      </div>
    </td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
