<?php
require_once '../includes/db.php';
if (!isLoggedIn() || !isAdmin()) redirect('../index.php');

$pageTitle = 'Admin Dashboard';
$isAdminPage = true;
include '../includes/header.php';

$total_surveys   = $conn->query("SELECT COUNT(*) as c FROM surveys")->fetch_assoc()['c'];
$total_responses = $conn->query("SELECT COUNT(*) as c FROM responses")->fetch_assoc()['c'];
$total_users     = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$active_surveys  = $conn->query("SELECT COUNT(*) as c FROM surveys WHERE is_active=1")->fetch_assoc()['c'];

// Recent responses
$recent = $conn->query("
    SELECT r.submitted_at, u.username, s.title
    FROM responses r
    JOIN users u ON u.id = r.user_id
    JOIN surveys s ON s.id = r.survey_id
    ORDER BY r.submitted_at DESC
    LIMIT 8
");

// Monthly response chart data (last 6 months)
$monthly = $conn->query("
    SELECT DATE_FORMAT(submitted_at, '%b %Y') as month,
           COUNT(*) as total
    FROM responses
    WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(submitted_at, '%Y-%m')
    ORDER BY submitted_at ASC
");
$months = []; $counts = [];
while ($row = $monthly->fetch_assoc()) {
    $months[] = $row['month'];
    $counts[] = $row['total'];
}
?>

<div class="page-header">
  <h2>Admin Dashboard</h2>
  <p>Welcome back, <?= htmlspecialchars($_SESSION['username']) ?> 👋</p>
</div>

<!-- Stats -->
<div class="grid-3" style="margin-bottom:1.5rem; grid-template-columns: repeat(4,1fr);">
  <div class="stat-card">
    <div class="stat-icon" style="background:#DBEAFE;">📋</div>
    <div class="stat-info"><h3><?= $total_surveys ?></h3><p>Total Surveys</p></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#D1FAE5;">✅</div>
    <div class="stat-info"><h3><?= $active_surveys ?></h3><p>Active Surveys</p></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#FEF3C7;">💬</div>
    <div class="stat-info"><h3><?= $total_responses ?></h3><p>Responses</p></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#EDE9FE;">👥</div>
    <div class="stat-info"><h3><?= $total_users ?></h3><p>Registered Users</p></div>
  </div>
</div>

<div class="grid-2">
  <!-- Response trend chart -->
  <div class="card">
    <h3 style="font-family:'DM Serif Display',serif; margin-bottom:1.2rem;">Response Trend (Last 6 Months)</h3>
    <?php if (count($months) === 0): ?>
      <p style="color:var(--gray); text-align:center; padding:2rem;">No data yet</p>
    <?php else: ?>
    <canvas id="trendChart"></canvas>
    <script>
    new Chart(document.getElementById('trendChart'), {
      type: 'line',
      data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
          label: 'Responses',
          data: <?= json_encode($counts) ?>,
          borderColor: '#0D9488',
          backgroundColor: 'rgba(13,148,136,0.1)',
          tension: 0.4,
          fill: true,
          pointBackgroundColor: '#0D9488',
          pointRadius: 5
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
      }
    });
    </script>
    <?php endif; ?>
  </div>

  <!-- Recent responses -->
  <div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem;">
      <h3 style="font-family:'DM Serif Display',serif;">Recent Responses</h3>
      <a href="surveys.php" class="btn btn-secondary btn-sm">All Surveys</a>
    </div>
    <?php if ($recent->num_rows === 0): ?>
      <p style="color:var(--gray); text-align:center; padding:2rem;">No responses yet</p>
    <?php else: ?>
    <table>
      <thead><tr><th>User</th><th>Survey</th><th>Time</th></tr></thead>
      <tbody>
        <?php while ($r = $recent->fetch_assoc()): ?>
        <tr>
          <td><strong><?= htmlspecialchars($r['username']) ?></strong></td>
          <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($r['title']) ?></td>
          <td style="font-size:0.82rem;color:var(--gray);"><?= date('d M, H:i', strtotime($r['submitted_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<!-- Quick actions -->
<div style="margin-top:1.5rem; display:flex; gap:1rem; flex-wrap:wrap;">
  <a href="surveys.php" class="btn btn-primary">📋 Manage Surveys</a>
  <a href="create_survey.php" class="btn btn-secondary">➕ Create New Survey</a>
  <a href="users.php" class="btn btn-secondary">👥 Manage Users</a>
</div>

<?php include '../includes/footer.php'; ?>
