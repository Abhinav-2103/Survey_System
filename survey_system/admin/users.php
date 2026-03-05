<?php
require_once '../includes/db.php';
if (!isLoggedIn() || !isAdmin()) redirect('../index.php');

// Toggle admin role
if (isset($_GET['toggle_role'])) {
    $uid = intval($_GET['toggle_role']);
    if ($uid !== $_SESSION['user_id']) { // Can't demote yourself
        $current = $conn->query("SELECT role FROM users WHERE id=$uid")->fetch_assoc()['role'];
        $new = $current === 'admin' ? 'user' : 'admin';
        $conn->query("UPDATE users SET role='$new' WHERE id=$uid");
    }
    redirect('users.php');
}

// Delete user
if (isset($_GET['delete'])) {
    $uid = intval($_GET['delete']);
    if ($uid !== $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$uid");
    }
    redirect('users.php');
}

$pageTitle = 'Manage Users';
$isAdminPage = true;
include '../includes/header.php';

$users = $conn->query("
    SELECT u.*, COUNT(r.id) as response_count
    FROM users u
    LEFT JOIN responses r ON r.user_id = u.id
    GROUP BY u.id
    ORDER BY u.created_at DESC
");
?>

<div class="page-header">
  <h2>Manage Users</h2>
  <p>View and manage all registered accounts</p>
</div>

<div class="card">
<table>
  <thead>
    <tr>
      <th>Username</th>
      <th>Email</th>
      <th>Role</th>
      <th>Surveys Taken</th>
      <th>Joined</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php while ($u = $users->fetch_assoc()): ?>
  <tr>
    <td><strong><?= htmlspecialchars($u['username']) ?></strong> <?= $u['id'] === $_SESSION['user_id'] ? '<span style="font-size:0.75rem;color:var(--teal);">(you)</span>' : '' ?></td>
    <td style="color:var(--gray);"><?= htmlspecialchars($u['email']) ?></td>
    <td><span class="badge <?= $u['role']==='admin' ? 'badge-blue' : 'badge-green' ?>"><?= ucfirst($u['role']) ?></span></td>
    <td><?= $u['response_count'] ?></td>
    <td style="font-size:0.85rem;color:var(--gray);"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
    <td>
      <?php if ($u['id'] !== $_SESSION['user_id']): ?>
      <div style="display:flex; gap:0.5rem;">
        <a href="users.php?toggle_role=<?= $u['id'] ?>" class="btn btn-secondary btn-sm"
           onclick="return confirm('Change this user\'s role?')">
          <?= $u['role']==='admin' ? '👤 Make User' : '🔑 Make Admin' ?>
        </a>
        <a href="users.php?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this user? Their responses will remain.')">🗑</a>
      </div>
      <?php else: ?>
        <span style="color:var(--gray); font-size:0.85rem;">—</span>
      <?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>

<?php include '../includes/footer.php'; ?>
