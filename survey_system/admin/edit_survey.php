<?php
require_once '../includes/db.php';
if (!isLoggedIn() || !isAdmin()) redirect('../index.php');

$id = intval($_GET['id'] ?? 0);
$survey = $conn->query("SELECT * FROM surveys WHERE id=$id")->fetch_assoc();
if (!$survey) { echo "Survey not found."; exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = clean($_POST['title']);
    $description = clean($_POST['description']);
    $is_active   = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE surveys SET title=?, description=?, is_active=? WHERE id=?");
    $stmt->bind_param("ssii", $title, $description, $is_active, $id);
    $stmt->execute();
    $success = "Survey updated successfully.";
    $survey = $conn->query("SELECT * FROM surveys WHERE id=$id")->fetch_assoc();
}

$pageTitle = 'Edit Survey';
$isAdminPage = true;
include '../includes/header.php';

$questions = $conn->query("SELECT * FROM questions WHERE survey_id=$id ORDER BY sort_order");
?>

<div class="page-header">
  <a href="surveys.php" style="color:var(--teal); text-decoration:none; font-size:0.9rem;">← Back</a>
  <h2 style="margin-top:0.5rem;">Edit Survey</h2>
</div>

<?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="grid-2">
<!-- Edit basic info -->
<div class="card">
  <h3 style="font-family:'DM Serif Display',serif; margin-bottom:1.2rem;">Survey Details</h3>
  <form method="POST">
    <div class="form-group">
      <label>Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($survey['title']) ?>" required>
    </div>
    <div class="form-group">
      <label>Description</label>
      <textarea name="description"><?= htmlspecialchars($survey['description']) ?></textarea>
    </div>
    <div class="form-group">
      <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" <?= $survey['is_active'] ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:var(--teal);">
        Active (visible to users)
      </label>
    </div>
    <button type="submit" class="btn btn-primary">💾 Save Changes</button>
  </form>
</div>

<!-- Questions list -->
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem;">
    <h3 style="font-family:'DM Serif Display',serif;">Questions (<?= $questions->num_rows ?>)</h3>
    <a href="../results.php?id=<?= $id ?>" class="btn btn-secondary btn-sm">📊 View Results</a>
  </div>
  <?php if ($questions->num_rows === 0): ?>
    <p style="color:var(--gray); text-align:center; padding:1rem;">No questions yet.</p>
  <?php else: ?>
    <div style="display:flex; flex-direction:column; gap:0.7rem;">
    <?php $n=1; while ($q = $questions->fetch_assoc()): ?>
      <div style="background:var(--bg); border-radius:10px; padding:0.85rem 1rem; display:flex; justify-content:space-between; align-items:center;">
        <div>
          <span style="font-size:0.78rem; color:var(--teal); font-weight:600;">Q<?= $n++ ?> · <?= strtoupper($q['question_type']) ?></span>
          <p style="font-size:0.9rem; margin-top:0.2rem;"><?= htmlspecialchars(substr($q['question_text'], 0, 60)) ?><?= strlen($q['question_text']) > 60 ? '…' : '' ?></p>
        </div>
        <?php if ($q['is_required']): ?>
          <span class="badge badge-blue" style="flex-shrink:0;">Required</span>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
    </div>
    <p style="margin-top:1rem; font-size:0.82rem; color:var(--gray);">
      To add/remove questions, delete this survey and create a new one (question editing coming soon).
    </p>
  <?php endif; ?>
</div>
</div>

<?php include '../includes/footer.php'; ?>
