<?php
require_once 'includes/db.php';
if (!isLoggedIn()) redirect('index.php');

$pageTitle = 'Browse Surveys';
include 'includes/header.php';

$surveys = $conn->query("
    SELECT s.*, u.username, 
           COUNT(DISTINCT r.id) as response_count
    FROM surveys s
    LEFT JOIN users u ON s.created_by = u.id
    LEFT JOIN responses r ON r.survey_id = s.id
    WHERE s.is_active = 1
    GROUP BY s.id
    ORDER BY s.created_at DESC
");
?>

<div class="page-header">
  <h2>Available Surveys</h2>
  <p>Participate in surveys and share your feedback</p>
</div>

<?php if ($surveys->num_rows === 0): ?>
  <div class="card" style="text-align:center; padding: 3rem;">
    <div style="font-size:3rem; margin-bottom:1rem;">📋</div>
    <h3>No surveys available yet</h3>
    <p style="color:var(--gray); margin-top:0.5rem;">Check back soon!</p>
  </div>
<?php else: ?>
<div class="grid-2">
  <?php while ($s = $surveys->fetch_assoc()): ?>
    <?php
    // Check if user already responded
    $uid = $_SESSION['user_id'];
    $sid = $s['id'];
    $already = $conn->query("SELECT id FROM responses WHERE survey_id=$sid AND user_id=$uid")->num_rows > 0;

    // Count questions
    $qcount = $conn->query("SELECT COUNT(*) as c FROM questions WHERE survey_id=$sid")->fetch_assoc()['c'];
    ?>
    <div class="card" style="display:flex; flex-direction:column; gap:1rem;">
      <div>
        <h3 style="font-family:'DM Serif Display',serif; font-size:1.2rem;"><?= htmlspecialchars($s['title']) ?></h3>
        <p style="color:var(--gray); font-size:0.9rem; margin-top:0.4rem;"><?= htmlspecialchars($s['description']) ?></p>
      </div>
      <div style="display:flex; gap:1rem; font-size:0.82rem; color:var(--gray);">
        <span>📝 <?= $qcount ?> questions</span>
        <span>👥 <?= $s['response_count'] ?> responses</span>
        <span>👤 <?= htmlspecialchars($s['username']) ?></span>
      </div>
      <div style="display:flex; gap:0.7rem; align-items:center; margin-top:auto;">
        <?php if ($already): ?>
          <span class="badge badge-green">✓ Completed</span>
          <a href="results.php?id=<?= $sid ?>" class="btn btn-secondary btn-sm">View Results</a>
        <?php else: ?>
          <a href="take_survey.php?id=<?= $sid ?>" class="btn btn-primary btn-sm">Take Survey →</a>
        <?php endif; ?>
      </div>
    </div>
  <?php endwhile; ?>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
