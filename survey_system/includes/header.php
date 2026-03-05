<?php
// includes/header.php
// Usage: include with $pageTitle set
$pageTitle = isset($pageTitle) ? $pageTitle : 'Survey System';
$isAdminPage = isset($isAdminPage) ? $isAdminPage : false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> – SurveyPro</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy:  #0F1B35;
    --teal:  #0D9488;
    --teal2: #14B8A6;
    --cream: #F8F5EF;
    --white: #FFFFFF;
    --gray:  #6B7280;
    --light: #E5E7EB;
    --bg:    #F3F4F6;
    --danger:#EF4444;
    --success:#10B981;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--navy);
    min-height: 100vh;
  }

  /* NAV */
  nav {
    background: var(--navy);
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 64px;
    position: sticky; top: 0; z-index: 100;
    box-shadow: 0 2px 16px rgba(0,0,0,0.3);
  }

  .nav-brand {
    display: flex; align-items: center; gap: 0.6rem;
    color: white; text-decoration: none;
    font-family: 'DM Serif Display', serif;
    font-size: 1.2rem;
  }

  .nav-brand .icon {
    background: var(--teal);
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
  }

  .nav-links { display: flex; align-items: center; gap: 0.5rem; }

  .nav-links a {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    padding: 0.5rem 0.9rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.2s;
  }

  .nav-links a:hover, .nav-links a.active {
    color: white;
    background: rgba(255,255,255,0.1);
  }

  .nav-links .btn-logout {
    background: rgba(239,68,68,0.15);
    color: #FCA5A5;
    margin-left: 0.5rem;
  }

  .nav-links .btn-logout:hover {
    background: rgba(239,68,68,0.3);
    color: white;
  }

  .nav-user {
    color: rgba(255,255,255,0.5);
    font-size: 0.85rem;
    padding-right: 0.5rem;
  }

  /* MAIN LAYOUT */
  main { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem; }

  /* PAGE HEADER */
  .page-header {
    margin-bottom: 2rem;
  }
  .page-header h2 {
    font-family: 'DM Serif Display', serif;
    font-size: 1.9rem;
    color: var(--navy);
  }
  .page-header p { color: var(--gray); margin-top: 0.3rem; }

  /* CARDS */
  .card {
    background: var(--white);
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
  }

  /* GRID */
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
  .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; }

  @media(max-width: 768px) {
    .grid-2, .grid-3 { grid-template-columns: 1fr; }
  }

  /* STAT CARDS */
  .stat-card {
    background: var(--white);
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .stat-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
  }

  .stat-info h3 { font-size: 1.9rem; font-weight: 700; color: var(--navy); line-height: 1; }
  .stat-info p  { font-size: 0.85rem; color: var(--gray); margin-top: 0.2rem; }

  /* BUTTONS */
  .btn {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.65rem 1.2rem;
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.2s;
  }

  .btn-primary { background: var(--teal); color: white; }
  .btn-primary:hover { background: var(--teal2); }

  .btn-danger { background: #FEE2E2; color: var(--danger); }
  .btn-danger:hover { background: var(--danger); color: white; }

  .btn-secondary { background: var(--light); color: var(--navy); }
  .btn-secondary:hover { background: #D1D5DB; }

  .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.82rem; }

  /* TABLE */
  table { width: 100%; border-collapse: collapse; }
  th {
    background: var(--bg);
    padding: 0.75rem 1rem;
    text-align: left;
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--gray);
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }
  td { padding: 0.9rem 1rem; border-bottom: 1px solid var(--light); font-size: 0.93rem; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #FAFAFA; }

  /* BADGES */
  .badge {
    display: inline-block;
    padding: 0.25rem 0.7rem;
    border-radius: 99px;
    font-size: 0.78rem;
    font-weight: 600;
  }
  .badge-green  { background: #D1FAE5; color: #065F46; }
  .badge-red    { background: #FEE2E2; color: #991B1B; }
  .badge-blue   { background: #DBEAFE; color: #1E40AF; }

  /* FORM ELEMENTS */
  .form-group { margin-bottom: 1.2rem; }

  .form-group label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 0.4rem;
    color: var(--navy);
  }

  .form-group input,
  .form-group textarea,
  .form-group select {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--light);
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.95rem;
    background: white;
    color: var(--navy);
    transition: border-color 0.2s;
  }

  .form-group input:focus,
  .form-group textarea:focus,
  .form-group select:focus {
    outline: none;
    border-color: var(--teal);
  }

  .form-group textarea { resize: vertical; min-height: 90px; }

  /* ALERT */
  .alert {
    padding: 0.85rem 1rem;
    border-radius: 10px;
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
  }
  .alert-error   { background: #FEE2E2; color: #991B1B; }
  .alert-success { background: #D1FAE5; color: #065F46; }
</style>
</head>
<body>
<nav>
  <a href="<?= $isAdminPage ? '../index.php' : 'index.php' ?>" class="nav-brand">
    <div class="icon">📋</div>
    SurveyPro
  </a>
  <div class="nav-links">
    <?php if (isLoggedIn()): ?>
      <span class="nav-user">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
      <?php if ($isAdminPage): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="surveys.php">Surveys</a>
        <a href="users.php">Users</a>
        <a href="../surveys.php">View Site</a>
      <?php else: ?>
        <a href="surveys.php">Browse Surveys</a>
        <?php if (isAdmin()): ?>
          <a href="admin/dashboard.php">Admin Panel</a>
        <?php endif; ?>
      <?php endif; ?>
      <a href="<?= $isAdminPage ? '../logout.php' : 'logout.php' ?>" class="btn-logout">Logout</a>
    <?php else: ?>
      <a href="index.php">Login</a>
    <?php endif; ?>
  </div>
</nav>
<main>
